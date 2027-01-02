<?php
// SiteGround must authenticate this folder through Security > Protected URLs.
// Never trust HTTP_X_REMOTE_USER or any other client-supplied identity header.
header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: frame-ancestors 'none'");
// This folder MUST remain protected by SiteGround Protected URLs.
// PHP_AUTH_USER identifies the Basic-auth user; SiteGround must validate the password.
// It must never be treated as authentication on an unprotected URL.
$user = '';
foreach (['REMOTE_USER', 'REDIRECT_REMOTE_USER', 'PHP_AUTH_USER'] as $field) {
    $candidate = $_SERVER[$field] ?? '';
    if (is_string($candidate) && trim($candidate) !== '') {
        $user = $candidate;
        break;
    }
}
if (!is_string($user) || trim($user) === '') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Mission Control requires operator clearance.');
}

// Firing notes belong to a mission and are kept outside the public web root.
if (isset($_GET['firing_notes'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    function note_reply($status, $body) {
        http_response_code($status);
        exit(json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    if (!in_array($method, ['GET', 'POST'], true)) note_reply(405, ['ok'=>false, 'error'=>'Method not allowed.']);
    if (($_SERVER['HTTP_X_GENE_NOTES'] ?? '') !== '1') note_reply(403, ['ok'=>false, 'error'=>'Open notes from Mission Control.']);
    $input = [];
    if ($method === 'POST') {
        $body = file_get_contents('php://input', false, null, 0, 300001);
        if (strlen($body) > 300000) note_reply(413, ['ok'=>false, 'error'=>'Note is too long.']);
        $input = json_decode($body, true);
        if (!is_array($input)) note_reply(400, ['ok'=>false, 'error'=>'Invalid note.']);
    }
    $mission = $method === 'POST' ? ($input['mission_id'] ?? '') : ($_GET['mission_id'] ?? '');
    if (!is_string($mission) || trim($mission) === '' || strlen($mission) > 200) note_reply(400, ['ok'=>false, 'error'=>'A saved mission is required.']);
    $directory = dirname(__DIR__, 2) . '/gene-firing-notes';
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) note_reply(503, ['ok'=>false, 'error'=>'Firing note storage is unavailable.']);
    $path = $directory . '/' . hash('sha256', $mission) . '.jsonl';
    if ($method === 'POST') {
        $text = $input['text'] ?? '';
        $id = $input['note_id'] ?? '';
        $stage = $input['stage'] ?? '';
        if (!is_string($text) || trim($text) === '' || strlen($text) > 8000 || !is_string($id) || !preg_match('/^[a-zA-Z0-9-]{16,80}$/', $id)) note_reply(400, ['ok'=>false, 'error'=>'Enter a note of up to 8,000 bytes.']);
        if (!in_array($stage, ['', 'pre_launch', 'reveal'], true)) note_reply(400, ['ok'=>false, 'error'=>'Choose a valid note type.']);
        $measurement = $input['measurement'] ?? null;
        if ($measurement !== null) {
            $kind = is_array($measurement) ? ($measurement['kind'] ?? '') : '';
            $valid = in_array($kind, ['camera', 'reference', 'forecast', 'cone'], true) && $stage === '';
            if ($kind === 'reference') {
                $temp = $measurement['temp'] ?? null;
                $at = $measurement['at'] ?? null;
                $valid = $valid && (is_float($temp) || is_int($temp)) && $temp >= -459.67 &&
                    is_int($at) && $at > 0 && $at <= (time() + 60) * 1000 &&
                    in_array($measurement['source'] ?? '', ['Skutt', 'Handheld'], true);
                if ($valid) $measurement = ['kind'=>$kind, 'temp'=>$temp, 'at'=>$at, 'source'=>$measurement['source']];
            } elseif ($kind === 'forecast') {
                $at = $measurement['at'] ?? null;
                $target = $measurement['target'] ?? null;
                $valid = $valid && is_int($at) && $at > 0 && $at <= (time() + 60) * 1000 &&
                    (is_float($target) || is_int($target)) &&
                    in_array($measurement['source'] ?? '', ['GREEN_0', 'Skutt', 'Handheld'], true);
                if ($valid) $measurement = ['kind'=>$kind, 'at'=>$at, 'target'=>$target, 'source'=>$measurement['source']];
            } else {
                $measurement = ['kind'=>$kind];
            }
            if (!$valid) note_reply(400, ['ok'=>false, 'error'=>'Invalid firing measurement.']);
        }
        $photo = $input['photo'] ?? null;
        if ($photo !== null) {
            $jpeg = is_string($photo) && strlen($photo) <= 280000 ? base64_decode($photo, true) : false;
            $info = $jpeg === false ? false : @getimagesizefromstring($jpeg);
            if (!$info || $info[2] !== IMAGETYPE_JPEG || $info[0] > 1600 || $info[1] > 1600 || ($measurement['kind'] ?? '') !== 'camera') {
                note_reply(400, ['ok'=>false, 'error'=>'Invalid paired-reading image.']);
            }
        }
        $handle = @fopen($path, 'c+');
        if (!$handle || !flock($handle, LOCK_EX)) note_reply(503, ['ok'=>false, 'error'=>'Could not save note. Your text is still in the box.']);
        $existing = false;
        $stageTaken = false;
        while (($line = fgets($handle)) !== false) {
            $entry = json_decode($line, true);
            if (!is_array($entry)) continue;
            if (($entry['note_id'] ?? '') === $id) $existing = true;
            if ($stage !== '' && ($entry['stage'] ?? '') === $stage) $stageTaken = true;
        }
        if (!$existing && $stageTaken) {
            flock($handle, LOCK_UN); fclose($handle);
            note_reply(409, ['ok'=>false, 'error'=>'This firing already has that note. You can save a follow-up as a firing observation.']);
        }
        if (!$existing) {
            $source = ['forecast'=>'gene_forecast', 'camera'=>'camera_capture'][$measurement['kind'] ?? ''] ?? 'human_observation';
            $entry = ['note_id'=>$id, 'mission_id'=>$mission, 'recorded_at'=>gmdate('c'), 'source'=>$source, 'operator'=>$user, 'text'=>trim($text)];
            if ($stage !== '') $entry['stage'] = $stage;
            if ($photo !== null) $entry['photo'] = $photo;
            if ($measurement !== null) $entry['measurement'] = $measurement;
            $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
            $written = fwrite($handle, $line);
            $flushed = fflush($handle);
            if ($written !== strlen($line) || !$flushed) {
                flock($handle, LOCK_UN); fclose($handle);
                note_reply(503, ['ok'=>false, 'error'=>'Could not confirm note storage. Retry with your text retained.']);
            }
        }
        flock($handle, LOCK_UN); fclose($handle);
        note_reply(200, ['ok'=>true]);
    }
    $entries = [];
    if (is_file($path)) {
        $handle = @fopen($path, 'r');
        if (!$handle || !flock($handle, LOCK_SH)) note_reply(503, ['ok'=>false, 'error'=>'Could not read firing notes.']);
        while (($line = fgets($handle)) !== false) {
            $entry = json_decode($line, true);
            if (is_array($entry)) $entries[] = $entry;
        }
        flock($handle, LOCK_UN); fclose($handle);
    }
    $review = null;
    $reviewPath = $directory . '/' . hash('sha256', $mission) . '.review.json';
    $reviewCurrent = false;
    if (is_file($reviewPath)) {
        $candidate = json_decode(file_get_contents($reviewPath), true);
        if (is_array($candidate) && ($candidate['mission_id'] ?? '') === $mission) {
            $review = $candidate;
            $reviewCurrent = is_file($path) && ($candidate['source_sha256'] ?? '') === hash_file('sha256', $path);
        }
    }
    note_reply(200, ['ok'=>true, 'mission_id'=>$mission, 'notes'=>$entries,
                    'review'=>$review, 'review_current'=>$reviewCurrent]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GENE Mission Control - ClaycrazE</title>
  <link rel="stylesheet" href="/css/styles.css?v=site-nav-1">

  <style>
    :root {
      --gene-bg: #090d10;
      --gene-panel: #101519;
      --gene-line: rgba(222, 211, 184, 0.18);
      --gene-cream: #e7ddc7;
      --gene-muted: #a9a79f;
      --gene-green: #9ac64e;
      --gene-amber: #d3a558;
      --gene-red: #c86155;
    }

    * { box-sizing: border-box; }
    body { margin: 0; }

    .mc-shell {
      width: min(1180px, calc(100% - 28px));
      margin: 34px auto 64px;
    }

    .mc-card {
      color: var(--gene-cream);
      background:
        radial-gradient(circle at 18% 18%, rgba(154, 198, 78, 0.07), transparent 30%),
        linear-gradient(145deg, #101519, #090d10);
      border: 1px solid rgba(231, 221, 199, 0.24);
      border-radius: 28px;
      box-shadow:
        0 24px 60px rgba(0, 0, 0, 0.38),
        inset 0 0 0 8px rgba(255, 255, 255, 0.018);
      overflow: hidden;
    }

    .mc-top {
      padding: 30px 34px 26px;
      border-bottom: 1px solid var(--gene-line);
    }

    .mc-kicker {
      margin: 0 0 8px;
      color: var(--gene-green);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 0.82rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .mc-title {
      margin: 0;
      font-family: Georgia, "Times New Roman", serif;
      font-size: clamp(2rem, 4vw, 3.5rem);
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .mc-subtitle {
      margin: 12px 0 0;
      color: var(--gene-muted);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 1.05rem;
      line-height: 1.5;
    }

    .mc-grid {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 22px;
      padding: 24px;
    }

    .panel {
      border: 1px solid var(--gene-line);
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.012);
      padding: 22px;
    }

    .panel-title {
      margin: 0 0 16px;
      color: var(--gene-cream);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 1.05rem;
      letter-spacing: 0.09em;
      text-transform: uppercase;
    }

    .field {
      margin-bottom: 16px;
    }

    .field label {
      display: block;
      margin-bottom: 7px;
      color: var(--gene-green);
      font-size: 0.78rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .field input,
    .field textarea {
      width: 100%;
      border: 1px solid rgba(231, 221, 199, 0.22);
      border-radius: 10px;
      background: #0a0f12;
      color: var(--gene-cream);
      padding: 12px 13px;
      font: inherit;
    }

    .field textarea {
      min-height: 110px;
      resize: vertical;
    }

    .field select {
      width: 100%;
      border: 1px solid rgba(231, 221, 199, 0.22);
      border-radius: 10px;
      background: #0a0f12;
      color: var(--gene-cream);
      padding: 12px 13px;
      font: inherit;
    }

    .mission-subsection {
      margin-top: 20px;
      padding-top: 18px;
      border-top: 1px solid rgba(231, 221, 199, 0.12);
    }

    .mission-subsection-title {
      margin: 0 0 13px;
      color: var(--gene-muted);
      font-size: 0.76rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }

    .choice-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
    }

    .choice-card {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      min-height: 48px;
      padding: 12px 13px;
      border: 1px solid rgba(231, 221, 199, 0.16);
      border-radius: 10px;
      background: #0a0f12;
      color: var(--gene-cream);
      line-height: 1.35;
      cursor: pointer;
    }

    .choice-card input {
      margin-top: 3px;
      accent-color: var(--gene-green);
    }

    .choice-card strong {
      display: block;
      color: var(--gene-cream);
      font-family: Georgia, "Times New Roman", serif;
      font-weight: 500;
    }

    .choice-card small {
      display: block;
      margin-top: 2px;
      color: var(--gene-muted);
      font-size: 0.78rem;
    }

    .conditional-box {
      display: none;
      margin-top: 12px;
      padding: 14px;
      border: 1px solid rgba(211, 165, 88, 0.28);
      border-radius: 10px;
      background: rgba(211, 165, 88, 0.035);
    }

    .conditional-box.show {
      display: block;
    }

    .inline-note {
      margin: 7px 0 0;
      color: var(--gene-muted);
      font-size: 0.82rem;
      line-height: 1.45;
    }

    .validation-note {
      display: none;
      margin-top: 12px;
      padding: 11px 13px;
      border: 1px solid rgba(200, 97, 85, 0.45);
      border-radius: 9px;
      color: #e5a49b;
      background: rgba(200, 97, 85, 0.055);
      line-height: 1.45;
    }

    .validation-note.show {
      display: block;
    }


    .mini-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
    }

    .mini-panel {
      padding: 13px;
      border: 1px solid rgba(231, 221, 199, 0.16);
      border-radius: 10px;
      background: #0a0f12;
    }

    .mini-panel label {
      display: block;
      margin-bottom: 7px;
      color: var(--gene-muted);
      font-size: 0.72rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .mini-panel input,
    .mini-panel select {
      width: 100%;
      border: 1px solid rgba(231, 221, 199, 0.22);
      border-radius: 8px;
      background: #080c0f;
      color: var(--gene-cream);
      padding: 10px 11px;
      font: inherit;
    }

    .mini-panel textarea {
      width: 100%;
      min-height: 84px;
      border: 1px solid rgba(231, 221, 199, 0.22);
      border-radius: 8px;
      background: #080c0f;
      color: var(--gene-cream);
      padding: 10px 11px;
      font: inherit;
      resize: vertical;
    }

    .mini-panel input[type="file"] {
      padding: 8px;
    }

    .zone-heading {
      margin: 0 0 10px;
      color: var(--gene-green);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 0.9rem;
      font-weight: 500;
      letter-spacing: 0.07em;
      text-transform: uppercase;
    }

    .firing-note-entry { padding: 12px 0; border-bottom: 1px solid var(--gene-line); }
    .firing-note-entry p { white-space: pre-wrap; overflow-wrap: anywhere; margin: 6px 0; }
    .firing-note-entry time { color: var(--gene-muted); font-size: .85rem; }
    .firing-note-pair { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 16px; }
    .heatwork-board {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-top: 14px;
    }

    .heatwork-card {
      padding: 15px;
      border: 1px solid rgba(154, 198, 78, 0.24);
      border-radius: 12px;
      background: rgba(154, 198, 78, 0.025);
    }

    .heatwork-card h3 {
      margin: 0 0 10px;
      color: var(--gene-cream);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 0.95rem;
      font-weight: 500;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    .metric-row {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      padding: 6px 0;
      border-bottom: 1px solid rgba(231, 221, 199, 0.08);
      color: var(--gene-muted);
      font-size: 0.86rem;
    }

    .metric-row:last-child {
      border-bottom: 0;
    }

    .metric-row strong {
      color: var(--gene-cream);
      font-weight: 500;
    }

    .heatwork-estimate {
      margin-top: 10px;
      padding-top: 10px;
      border-top: 1px solid rgba(154, 198, 78, 0.2);
      color: var(--gene-green);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 1.05rem;
    }

    @media (max-width: 760px) {
      .mini-grid,
      .heatwork-board {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 620px) {
      .choice-grid { grid-template-columns: 1fr; }
    }

    .countdown {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-top: 16px;
    }

    .count-box {
      padding: 18px 10px;
      border: 1px solid rgba(154, 198, 78, 0.28);
      border-radius: 14px;
      text-align: center;
      background: rgba(154, 198, 78, 0.03);
    }

    .count-value {
      display: block;
      color: var(--gene-green);
      font-family: Georgia, "Times New Roman", serif;
      font-size: clamp(2rem, 5vw, 3.3rem);
      line-height: 1;
    }

    .count-label {
      display: block;
      margin-top: 8px;
      color: var(--gene-muted);
      font-size: 0.72rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .status-box {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 16px 18px;
      border: 1px solid rgba(154, 198, 78, 0.5);
      border-radius: 12px;
      background: rgba(154, 198, 78, 0.04);
    }

    .status-label {
      color: var(--gene-muted);
      font-size: 0.8rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .status-value {
      color: var(--gene-green);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 1.3rem;
      letter-spacing: 0.06em;
    }

    .checklist {
      display: grid;
      gap: 10px;
      margin-top: 18px;
    }

    .checkline {
      display: flex;
      gap: 10px;
      align-items: flex-start;
      color: var(--gene-cream);
      line-height: 1.4;
    }

    .checkline input {
      margin-top: 3px;
      accent-color: var(--gene-green);
    }

    .limitations {
      display: none;
      margin-top: 16px;
      padding: 14px 16px;
      border: 1px solid rgba(211, 165, 88, 0.5);
      border-radius: 10px;
      background: rgba(211, 165, 88, 0.06);
      color: #e5c38b;
    }

    .limitations.show { display: block; }

    .ack {
      display: none;
      margin-top: 14px;
      padding: 12px 14px;
      border: 1px solid rgba(231, 221, 199, 0.18);
      border-radius: 10px;
      color: var(--gene-cream);
      background: rgba(255,255,255,0.01);
    }

    .ack.show { display: block; }


    .status-row {
      display: grid;
      grid-template-columns: 14px 1fr auto;
      align-items: center;
      gap: 10px;
      padding: 9px 0;
      border-bottom: 1px solid rgba(231, 221, 199, 0.08);
      font-family: Consolas, "Courier New", monospace;
      letter-spacing: 0.03em;
    }

    .status-row:last-child { border-bottom: 0; }

    .status-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #596166;
    }

    .status-row.ok .status-dot { background: var(--gene-green); }
    .status-row.limit .status-dot { background: var(--gene-amber); }
    .status-row.block .status-dot { background: var(--gene-red); }

    .check-status {
      color: var(--gene-muted);
      font-size: 0.82rem;
      letter-spacing: 0.06em;
    }

    .status-row.ok .check-status { color: var(--gene-green); }
    .status-row.limit .check-status { color: var(--gene-amber); }
    .status-row.block .check-status { color: var(--gene-red); }

    .human-authority {
      margin-top: 18px;
      padding: 14px 16px;
      border: 1px solid rgba(231, 221, 199, 0.28);
      border-radius: 10px;
      background: rgba(255,255,255,0.015);
    }

    .human-check {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--gene-cream);
      font-family: Georgia, "Times New Roman", serif;
      letter-spacing: 0.06em;
    }

    .human-check input {
      accent-color: var(--gene-green);
      transform: scale(1.12);
    }

    .button-row {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 22px;
    }

    .mc-button {
      min-height: 50px;
      padding: 12px 20px;
      border-radius: 10px;
      border: 1px solid rgba(154, 198, 78, 0.62);
      background: rgba(154, 198, 78, 0.04);
      color: var(--gene-green);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 0.95rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
    }

    .mc-button:hover:not(:disabled),
    .mc-button:focus-visible:not(:disabled) {
      background: rgba(154, 198, 78, 0.1);
      outline: none;
    }

    .mc-button:disabled {
      cursor: not-allowed;
      color: #676f72;
      border-color: rgba(103,111,114,0.4);
      background: rgba(103,111,114,0.04);
    }

    .mc-button.secondary {
      color: var(--gene-cream);
      border-color: rgba(231,221,199,0.25);
    }

    .mission-note {
      margin: 18px 0 0;
      color: var(--gene-muted);
      font-family: Georgia, "Times New Roman", serif;
      font-style: italic;
      line-height: 1.5;
    }

    .narration {
      min-height: 180px;
      border: 1px solid var(--gene-line);
      border-radius: 14px;
      padding: 18px;
      background: #0a0f12;
      color: var(--gene-cream);
      font-family: Georgia, "Times New Roman", serif;
      line-height: 1.6;
    }

    .narration strong {
      color: var(--gene-green);
      font-weight: 500;
    }

    .mc-footer {
      padding: 0 24px 24px;
      text-align: center;
      color: var(--gene-muted);
      font-family: Georgia, "Times New Roman", serif;
      font-style: italic;
    }

    @media (max-width: 900px) {
      .mc-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 620px) {
      .mc-shell { width: min(100% - 16px, 1180px); }
      .mc-top { padding: 24px 20px; }
      .mc-grid { padding: 16px; }
      .countdown { grid-template-columns: repeat(2, 1fr); }
    }
    .mc-shell { width: min(1040px, calc(100% - 28px)); margin: 16px auto 24px; }
    .mc-top { padding: 16px 20px; }
    .mc-top #geneSitterPanel {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 6px 14px;
      margin-top: 10px !important;
      padding: 8px 12px !important;
      border-color: var(--gene-line) !important;
      border-radius: 8px !important;
      font-size: .9rem;
    }
    #geneSitterPanel p { margin: 0; overflow-wrap: anywhere; }
    #geneSitterMessage { flex-basis: 100%; }
    #geneSitterMessage:empty { display: none; }
    .mc-title { font-size: 1.6rem; letter-spacing: .02em; }
    .mc-subtitle, .mc-kicker { display: none; }
    .mc-grid { padding: 16px; gap: 12px; }
    .panel { padding: 16px; min-width: 0; }
    .narration { min-height: 0; padding: 12px; }
    .countdown { display: flex; gap: 8px; margin-top: 8px; }
    .count-box { flex: 1; padding: 6px 2px; border: 0; }
    .count-value { font-size: 1.5rem; }
    summary { cursor: pointer; min-height: 44px; padding: 10px 0; }
    .security-pending {
      margin: 10px 16px 0;
      padding: 6px 10px;
      border-left: 3px solid var(--gene-amber);
      color: var(--gene-cream);
      font-size: .9rem;
      overflow-wrap: anywhere;
    }
    .plan-fields {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px 16px;
      margin-bottom: 14px;
    }
    .plan-fields .field { min-width: 0; margin: 0; }
    .plan-purpose { grid-column: 1 / -1; }
    .plan-purpose textarea { display: block; min-height: 72px; }
    @media (max-width: 620px) {
      .mc-shell { width: calc(100% - 16px); }
      .plan-fields { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width:620px) { .mc-grid { padding: 10px; } .mc-button { font-size: 1rem; letter-spacing: 0; } }

    [data-mc-page][hidden], .mc-grid[hidden], #mcHomeNote[hidden] { display: none !important; }
    .mc-grid { grid-template-columns: minmax(0, 1fr); }
    .mc-title a { color: inherit; text-decoration: none; }
    .mc-page-nav { display: grid; gap: 0; padding: 12px 24px; }
    .mc-page-nav a { padding: 16px 8px; color: var(--gene-cream); border-bottom: 1px solid var(--gene-line); text-decoration: none; font: 1.15rem Georgia, serif; }
    .mc-page-nav a:hover, .mc-page-nav a[aria-current="page"] { color: var(--gene-green); }
    .mc-page-nav a:focus-visible, .mc-title a:focus-visible { outline: 2px solid var(--gene-green); outline-offset: 3px; }
    .mc-home-note { padding: 0 32px; color: var(--gene-muted); }
    .mc-card[data-view="detail"] .mc-page-nav { display: flex; flex-wrap: wrap; gap: 0 16px; padding: 0 20px; }
    .mc-card[data-view="detail"] .mc-page-nav a { font-size: .95rem; min-height: 44px; padding: 9px 0; }
  </style>
</head>

<body class="practice-page">

  <header class="site-header">
    <div class="header-shell">
      <a class="site-brand" href="/index.html">
        <span class="site-title">ClaycrazE</span>
        <span class="site-tag">Theory &amp; Practice</span>
      </a>

      <nav class="site-nav" aria-label="Main navigation">
        <a href="/index.html">Home</a>
        <a href="/theory.html">Theory</a>
        <a class="active" aria-current="location" href="/gene-project.html">GENE</a>
        <a href="/practice.html">Practice</a>
      </nav>
    </div>
  </header>

  <main class="mc-shell">
    <section class="mc-card">

      <header class="mc-top">
        <p class="mc-kicker">GENE / Firing Mission</p>
        <h1 class="mc-title"><a href="/mission-control/" data-mc-link>Mission Control</a></h1>
        <p class="mc-subtitle">
          Define the target. Set the time. Verify readiness. GENE reports its own condition;
          you decide GO or NO-GO and confirm actual ignition separately.
        </p>
      </header>

      <nav class="mc-page-nav" aria-label="Mission Control pages">
        <a href="/mission-control/?page=firing-plan" data-mc-link data-mc-destination="firing-plan">Firing Plan</a>
        <a href="/mission-control/?page=preflight-readiness" data-mc-link data-mc-destination="preflight-readiness">Preflight Readiness</a>
        <a href="/mission-control/?page=firing-notes" data-mc-link data-mc-destination="firing-notes">Firing Notes</a>
        <a href="/mission-control/?page=gene-narration" data-mc-link data-mc-destination="gene-narration">GENE Narration</a>
        <a href="/mission-control/?page=mission-status" data-mc-link data-mc-destination="mission-status">Mission Status</a>
      </nav>
      <p class="mc-home-note" id="mcHomeNote">Choose a page to plan the firing, check readiness, or follow the record.</p>
      <div class="security-pending" id="clearanceStatus" role="status">Checking operator clearance and the local bridge…</div>
      <div class="mc-grid">

        <section data-mc-page="firing-plan" class="panel">
          <h2 class="panel-title">Firing plan</h2>
          <div class="plan-fields">
            <div class="field"><label for="missionName">Name</label><input id="missionName" type="text" placeholder="Name this firing"></div>
            <div class="field"><label for="launchTime">Date and planned ignition time</label><input id="launchTime" type="datetime-local"></div>
            <div class="field plan-purpose"><label for="missionTarget">Purpose</label><textarea id="missionTarget" placeholder="What do you want this firing to accomplish?"></textarea></div>
          </div>
          <div class="field"><label for="targetHeatwork">Heat work target</label><input id="targetHeatwork" type="text" placeholder="Example: Cone 10"><p class="inline-note">Record heat work accomplished in your firing notes as evidence becomes available.</p></div>
          <fieldset class="field" style="border:0;padding:0"><legend>Kiln names</legend><div class="choice-grid">
            <label class="choice-card"><input id="kilnRichie" type="checkbox"><span>Richie — electric, oxidation</span></label>
            <label class="choice-card"><input id="kilnPoorBoy" type="checkbox"><span>Poor Boy — gas</span></label>
          </div></fieldset>
          <div class="conditional-box" id="poorBoyAtmosphereBox"><fieldset style="border:0;padding:0"><legend>Poor Boy atmosphere</legend><div class="choice-grid">
            <label class="choice-card"><input type="radio" id="atmosphereOxidation" name="poorBoyAtmosphere" value="Oxidation"><span>Oxidation</span></label>
            <label class="choice-card"><input type="radio" id="atmosphereReduction" name="poorBoyAtmosphere" value="Reduction"><span>Reduction</span></label>
          </div></fieldset></div>

          <fieldset class="field" style="border:0;padding:0"><legend>Kiln sitter fitted for this mission?</legend><div class="choice-grid">
            <label class="choice-card"><input type="radio" id="sitterFitted" name="sitterRequirement" value="required" checked><span>Yes — confirm raised (ON position)</span></label>
            <label class="choice-card"><input type="radio" id="sitterNotFitted" name="sitterRequirement" value="not_fitted"><span>No — no kiln sitter fitted</span></label>
          </div><p class="inline-note">For a fitted sitter, full READY requires a fresh, confirmed raised bar. This observes position only.</p></fieldset>

          <div class="validation-note" id="missionValidation"></div>

          <div class="button-row">
            <button type="button" class="mc-button" id="savePlan" disabled
              data-owner="<?= hash('sha256', $user) ?>">SAVE PLAN &amp; START COUNTDOWN</button>
          </div>
          <p class="inline-note" id="planFeedback" role="status">Save publishes the planned countdown. Run preflight separately to assess readiness.</p>
          <h3 id="clockLabel">No countdown scheduled</h3>
          <div class="countdown" aria-label="Countdown">
            <div class="count-box">
              <span class="count-value" id="days">00</span>
              <span class="count-label">Days</span>
            </div>
            <div class="count-box">
              <span class="count-value" id="hours">00</span>
              <span class="count-label">Hours</span>
            </div>
            <div class="count-box">
              <span class="count-value" id="minutes">00</span>
              <span class="count-label">Minutes</span>
            </div>
            <div class="count-box">
              <span class="count-value" id="seconds">00</span>
              <span class="count-label">Seconds</span>
            </div>
          </div>

          <p class="mission-note">
            At zero the clock stops. Only you can declare GO and confirm ignition.
          </p>
        </section>

        <section data-mc-page="preflight-readiness" class="panel">
          <h2 class="panel-title">Preflight Readiness</h2>

          <div class="status-box">
            <div>
              <div class="status-label">GENE status</div>
              <div class="status-value" id="readiness">NOT READY</div>
            </div>
            <div class="status-label">Human authority final</div>
          </div>

          <details><summary>Readiness checks</summary>
          <div class="checklist" id="geneChecks">
            <div class="checkline status-row" data-key="kiln_probe_data">
              <span class="status-dot"></span><span>KILN / PROBE DATA</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="kiln_sitter_position">
              <span class="status-dot"></span><span>KILN SITTER POSITION</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="camera_network">
              <span class="status-dot"></span><span>CAMERA NETWORK</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="camera_stream">
              <span class="status-dot"></span><span>CAMERA STREAM</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="audio_stream">
              <span class="status-dot"></span><span>AUDIO STREAM</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="local_event_storage">
              <span class="status-dot"></span><span>LOCAL EVENT STORAGE</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="memory_comparison">
              <span class="status-dot"></span><span>MEMORY / COMPARISON</span><strong class="check-status">WAIT</strong>
            </div>
            <div class="checkline status-row" data-key="public_transmission">
              <span class="status-dot"></span><span>PUBLIC TRANSMISSION</span><strong class="check-status">WAIT</strong>
            </div>
          </div>

          </details>
          <div class="limitations" id="limitations">
            <strong>READY WITH LIMITATIONS</strong>
            <div id="limitationsList">One or more non-critical mission conditions remain unresolved.</div>
          </div>

          <label class="ack" id="ackBox">
            <input type="checkbox" id="ackLimitations">
            I have seen and accept the stated limitations.
          </label>

          <div class="human-authority">
            <label class="human-check">
              <input type="checkbox" id="humanPresent">
              <span>HUMAN PRESENT AND RESPONSIBLE</span>
            </label>
          </div>

          <div class="button-row">
            <button class="mc-button secondary" id="evaluateButton" type="button" disabled>Run Preflight</button>
            <button class="mc-button" id="launchButton" type="button" disabled>DECLARE GO</button>
          </div>
          <p class="inline-note">GO records permission to proceed. After actual ignition, use Confirm Ignition in Mission Status.</p>
          <p class="inline-note" id="launchFeedback" role="status" hidden></p>
        </section>

        <section data-mc-page="firing-notes" class="panel" style="grid-column:1 / -1">
          <h2 class="panel-title">Firing notes</h2>
          <section aria-label="Firing question and reveal">
            <div class="firing-note-pair">
              <div><h3>Before launch</h3><div id="preLaunchNote">What do you want GENE to watch for?</div></div>
              <div><h3>At reveal</h3><div id="revealNote">What did the firing trace, witness cones and pots show?</div></div>
            </div>
            <div class="button-row">
              <a href="/kiln-watch-graph.html" id="currentFiringTrace">Current firing trace</a>
              <a href="/gene/firing_archive/">Firing archive</a>
              <a id="firingNotesPermalink" hidden>Link to this firing’s notes</a>
              <a id="currentFiringNotes" href="/mission-control/?page=firing-notes" hidden>Current firing notes</a>
            </div>
          </section>
          <div id="firingNoteEditor">
            <p class="inline-note">Record damper changes, flame, cone evidence, heat work accomplished, or anything worth revisiting. Each entry is timestamped and kept with this mission. Use [remember] for a lesson to retain, [question] for an unresolved question, or [test] for a system test.</p>
            <div class="field"><label for="firingNoteStage">Note type</label><select id="firingNoteStage">
              <option value="">Firing observation</option>
              <option value="pre_launch">Before launch</option>
              <option value="reveal">At reveal</option>
            </select></div>
            <div class="field"><label for="firingNote">Your observation</label><textarea id="firingNote" maxlength="8000" placeholder="Example: Damper closed slightly. Flame softened; temperature rise slowed."></textarea></div>
            <button class="mc-button" id="addNoteButton" type="button" disabled>Add note</button>
          </div>
          <section id="firingMeasurements" hidden aria-labelledby="firingMeasurementsHeading">
            <h3 id="firingMeasurementsHeading">Paired readings and finish estimates</h3>
            <div class="field"><label for="referenceTemperature">Skutt or handheld reading in °F</label><input type="number" step="any" id="referenceTemperature"></div>
            <div class="field"><label for="referenceSource">Reference instrument</label><select id="referenceSource"><option>Skutt</option><option>Handheld</option></select></div>
            <div class="button-row">
              <button class="mc-button" type="button" id="capturePair">Save camera and probe</button>
              <button class="mc-button secondary" type="button" id="saveReference">Save instrument and probe</button>
            </div>
            <div class="field"><label for="finishTarget">Estimated cone endpoint in °F</label><input type="number" step="any" id="finishTarget"><p class="inline-note">Use the endpoint for your cone and planned final rate. Estimates assume the current rate continues.</p></div>
            <p class="inline-note" id="finishEstimate">Waiting for a temperature target.</p>
            <div class="field"><label for="coneObserved">Witness cone and shelf observed</label><input id="coneObserved" maxlength="300" placeholder="Example: Cone 10 bent on the middle shelf"></div>
            <button class="mc-button secondary" type="button" id="saveCone">Record cone observation now</button>
            <p class="inline-note" id="measurementStatus" role="status"></p>
          </section>
          <button class="mc-button secondary" id="refreshNotesButton" type="button" disabled>Refresh notes</button>
          <p class="inline-note" id="notesStatus" role="status">Publish the firing plan through preflight to attach notes to a mission.</p>
          <div id="firingNotesList"></div>
          <section aria-labelledby="noteReviewHeading" style="margin-top:24px">
            <h3 id="noteReviewHeading">GENE's review</h3>
            <p class="inline-note" id="noteReviewStatus" role="status">Awaiting Cosmo's next review.</p>
            <div id="noteReviewList"></div>
            <p class="inline-note">Your words remain human observations. GENE's interpretations are separate; selection for recollection does not establish a cause or verify a lesson.</p>
          </section>
        </section>

        <section data-mc-page="gene-narration" class="panel">
          <h2 class="panel-title">GENE Narration</h2>
          <div class="narration" id="narration">
            <strong>GENE:</strong> Waiting for the mission record.
          </div>
          <div id="missionNarrationJournal" data-firing-broadcast data-mission-id="" class="narration"></div>
        </section>

        <section data-mc-page="mission-status" class="panel"><h2 class="panel-title">Mission status: <span id="operatorMissionStatus">PLANNED</span></h2>
          <p>GENE reports readiness; the operator decides GO or NO-GO.</p>
          <div class="field"><label for="decisionReason">Decision reason</label><textarea id="decisionReason" maxlength="2000" placeholder="Required for NO-GO, HOLD, SCRUB or ABORT"></textarea></div>
          <div class="button-row" aria-label="Operator mission commands">
          <button class="mc-button" type="button" data-command="NO-GO" disabled>NO-GO</button><button class="mc-button" type="button" data-command="HOLD" disabled>HOLD</button><button class="mc-button" type="button" data-command="RESUME COUNT" disabled>RESUME COUNT</button><button class="mc-button" type="button" data-command="SCRUB" disabled>SCRUB</button><button class="mc-button" type="button" data-command="CONFIRM IGNITION" disabled>CONFIRM IGNITION</button><button class="mc-button" type="button" data-command="ABORT" disabled>ABORT</button><button class="mc-button" type="button" data-command="COOLING" disabled>COOLING</button><button class="mc-button" type="button" data-command="COMPLETE" disabled>COMPLETE</button><button class="mc-button" type="button" data-command="NEW MISSION" disabled>NEW MISSION</button></div>
          <p class="mission-note">ABORT records the decision to end a firing; it does not operate kiln hardware. NEW MISSION must preserve the previous record.</p>
          <details><summary>Mission sequence</summary>
          <div class="narration">
            <strong>1.</strong> Enter and save the firing plan.<br>
            <strong>2.</strong> Countdown begins.<br>
            <strong>3.</strong> GENE performs preflight and reports readiness.<br>
            <strong>4.</strong> Operator declares GO, NO-GO or HOLD.<br>
            <strong>5.</strong> Human ignites kiln.<br>
            <strong>6.</strong> Operator selects CONFIRM IGNITION in Mission Status.<br>
            <strong>7.</strong> Firing states and narration unfold through the mission.<br>
            <strong>8.</strong> Recovery and debrief close the record.
          </div>

          </details>
          <div class="button-row">
            <a class="mc-button secondary" href="/observatory.html" style="text-decoration:none; display:inline-flex; align-items:center;">Back to Kiln Watch</a>
          </div>
        </section>

      </div>

      <div class="mc-footer">
        Witness. Remember. Transmit.
      </div>

    </section>
  </main>

  <script src="/js/gene-temperature.js?v=broadcast1"></script>
  <script src="/js/gene-firing-measurements.js?v=1"></script>
  <script>
    (() => {
      "use strict";

      const $ = (id) => document.getElementById(id);
      const savedNotesMission = new URL(window.location.href).searchParams.get("notes_mission");
      const mcPages = [...document.querySelectorAll("[data-mc-page]")];
      const mcLinks = [...document.querySelectorAll("[data-mc-link]")];
      function showMissionPage(focusHeading = false) {
        const requested = new URL(window.location.href).searchParams.get("page");
        const page = mcPages.find(panel => panel.dataset.mcPage === requested);
        mcPages.forEach(panel => panel.hidden = panel !== page);
        document.querySelector(".mc-grid").hidden = !page;
        document.querySelector(".mc-card").dataset.view = page ? "detail" : "home";
        $("mcHomeNote").hidden = !!page;
        mcLinks.forEach(link => {
          if (page && link.dataset.mcDestination === requested) link.setAttribute("aria-current", "page");
          else link.removeAttribute("aria-current");
        });
        const heading = page?.querySelector(".panel-title");
        document.title = heading ? `${heading.textContent} | GENE Mission Control` : "GENE Mission Control | ClaycrazE";
        if (focusHeading && heading) { heading.tabIndex = -1; heading.focus(); }
      }
      mcLinks.forEach(link => link.addEventListener("click", event => {
        if (savedNotesMission || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        window.history.pushState({}, "", link.href);
        showMissionPage(true);
      }));
      window.addEventListener("popstate", () => showMissionPage(true));
      showMissionPage();

      const statusRows = [...document.querySelectorAll(".status-row")];
      const PREFLIGHT_URL = "http://127.0.0.1:8765/preflight";
      const MISSION_PUBLISH_URL = "http://127.0.0.1:8765/mission-publish";

      // Enabled only after SG clearance and authenticated local bridge both succeed.
      let COMMANDS_ENABLED = false;
      let preflightInProgress = false;
      let launchInProgress = false;
      let planSaving = false;
      let missionVersion = {mission_id: null, revision: 0};
      let missionRecord = {};
      const commandButtons = [...document.querySelectorAll('[data-command]')];
      let noteSaving = false;
      let pendingNote = null;
      let notesRefresh = 0;
      async function notesRequest(method, body, missionId) {
        const url = new URL(window.location.href);
        url.search = "";
        url.searchParams.set("firing_notes", "1");
        if (method === "GET") url.searchParams.set("mission_id", missionId);
        const response = await fetch(url, {
          method, credentials: "same-origin", cache: "no-store",
          headers: {"X-GENE-Notes": "1", "Content-Type": "application/json"},
          ...(body ? {body: JSON.stringify(body)} : {})
        });
        let result;
        try { result = await response.json(); }
        catch (_) { throw new Error("Could not verify notes storage. Your text has been retained."); }
        if (!response.ok || !result.ok) throw new Error(result.error || "Firing notes unavailable.");
        return result;
      }
      function renderNoteReview(result) {
        $("noteReviewList").replaceChildren();
        const review = result.review;
        if (!review || review.mission_id !== missionRecord.mission_id) {
          $("noteReviewStatus").textContent = "Awaiting Cosmo's next review. Your notes remain saved.";
          return;
        }
        if (!result.review_current) {
          $("noteReviewStatus").textContent = "Notes have changed since the last review. Awaiting Cosmo's next cycle.";
          return;
        }
        $("noteReviewStatus").textContent = "Reviewed " + new Date(review.reviewed_at_utc).toLocaleString() + " — rule-based review; no external AI consulted.";
        const interpretations = Array.isArray(review.gene_interpretations) ? review.gene_interpretations : [];
        const memories = Array.isArray(review.recollections) ? review.recollections : [];
        for (const interpretation of interpretations) {
          const entry = document.createElement("p");
          entry.textContent = "GENE interpretation: " + interpretation.statement + " (Note " + interpretation.evidence.note_id + ")";
          $("noteReviewList").append(entry);
        }
        for (const memory of memories) {
          const entry = document.createElement("p");
          const label = document.createElement("strong");
          label.textContent = "Selected recollection — " + memory.kind.replaceAll("_", " ") + ": ";
          const words = document.createElement("span");
          words.textContent = memory.human_report;
          entry.append(label, words);
          $("noteReviewList").append(entry);
        }
        if (!memories.length) {
          const entry = document.createElement("p");
          entry.textContent = "No enduring recollection selected. Routine and system-test notes remain in the firing record.";
          $("noteReviewList").append(entry);
        }
      }
      async function refreshNotes() {
        const id = savedNotesMission || missionRecord.mission_id;
        const request = ++notesRefresh;
        $("firingNotesList").replaceChildren();
        $("preLaunchNote").textContent = "What do you want GENE to watch for?";
        $("revealNote").textContent = "What did the firing trace, witness cones and pots show?";
        $("noteReviewList").replaceChildren();
        $("noteReviewStatus").textContent = "Awaiting Cosmo's next review.";
        $("firingNotesPermalink").hidden = !id || !!savedNotesMission;
        if (!id) {
          $("notesStatus").textContent = "Save the firing plan before adding mission notes.";
          return;
        }
        $("firingNotesPermalink").href = `/mission-control/?page=firing-notes&notes_mission=${encodeURIComponent(id)}`;
        try {
          const result = await notesRequest("GET", null, id);
          if (request !== notesRefresh) return;
          if (!savedNotesMission && missionRecord.mission_id === id) restoreMeasurements(result.notes);
          renderNoteReview(result);
          for (const note of result.notes) {
            const entry = document.createElement("article");
            entry.className = "firing-note-entry";
            const time = document.createElement("time");
            time.dateTime = note.recorded_at;
            time.textContent = new Date(note.recorded_at).toLocaleString() +
              (note.measurement?.kind === "forecast" ? " — GENE estimate" : " — Your observation");
            const text = document.createElement("p");
            text.textContent = note.text;
            entry.append(time, text);
            if (typeof note.photo === "string" && /^[A-Za-z0-9+/]+={0,2}$/.test(note.photo)) {
              const image = document.createElement("img");
              image.src = "data:image/jpeg;base64," + note.photo;
              image.alt = "Camera frame saved with this paired reading";
              image.loading = "lazy";
              image.style.maxWidth = "100%";
              entry.append(image);
            }
            if (note.stage === "pre_launch") $("preLaunchNote").replaceChildren(entry);
            else if (note.stage === "reveal") $("revealNote").replaceChildren(entry);
            else $("firingNotesList").append(entry);
          }
          $("notesStatus").textContent = result.notes.length ? "Notes saved with this mission." : "No notes recorded for this mission yet.";
        } catch (error) {
          if (request === notesRefresh) $("notesStatus").textContent = error.message;
        }
      }
      async function addFiringNote() {
        const text = $("firingNote").value.trim();
        const id = missionRecord.mission_id;
        const stage = $("firingNoteStage").value;
        if (savedNotesMission || !id || !text || noteSaving) return;
        if (new TextEncoder().encode(text).length > 8000) {
          $("notesStatus").textContent = "Please shorten this note (maximum 8,000 bytes).";
          return;
        }
        if (!pendingNote || pendingNote.text !== text || pendingNote.mission_id !== id || pendingNote.stage !== stage) {
          pendingNote = {mission_id:id, text, stage, note_id:crypto.randomUUID()};
        }
        noteSaving = true;
        $("addNoteButton").disabled = true;
        $("notesStatus").textContent = "Saving note…";
        try {
          await notesRequest("POST", pendingNote, id);
          if (missionRecord.mission_id === id) {
            if ($("firingNote").value.trim() === text && $("firingNoteStage").value === stage) {
              $("firingNote").value = "";
              $("firingNoteStage").value = "";
            }
            pendingNote = null;
            await refreshNotes();
          }
        } catch (error) {
          if (missionRecord.mission_id === id) $("notesStatus").textContent = error.message;
        }
        finally {
          noteSaving = false;
          $("addNoteButton").disabled = !missionRecord.mission_id;
        }
      }
      $("addNoteButton").addEventListener("click", addFiringNote);
      $("refreshNotesButton").addEventListener("click", refreshNotes);
      if (savedNotesMission) {
        $("firingNoteEditor").hidden = true;
        $("currentFiringTrace").hidden = true;
        $("currentFiringNotes").hidden = false;
        $("refreshNotesButton").disabled = false;
        refreshNotes();
      }
      function syncMission(record) {
        const previousMissionId = missionRecord.mission_id;
        missionRecord = record || {};
        if (previousMissionId !== missionRecord.mission_id) {
          $("firingNote").value = "";
          $("firingNoteStage").value = "";
          pendingNote = null;
          resetMeasurements();
          if (!savedNotesMission) refreshNotes();
        }
        $("addNoteButton").disabled = !missionRecord.mission_id || noteSaving;
        $("refreshNotesButton").disabled = !savedNotesMission && (!missionRecord.mission_id || noteSaving);
        missionVersion = {mission_id: missionRecord.mission_id ?? null, revision: missionRecord.revision ?? 0};
        publicMissionStatus = missionRecord.mission_status || "PLANNED";
        countdownTime = missionRecord.planned_ignition || "";
        updateCountdown();
        if (!canPlan()) $("planFeedback").textContent = "Plan saving requires a PLANNED mission.";
        const words = typeof missionRecord.narration === "string" ? missionRecord.narration.trim() : "";
        const hasFiring = !!missionRecord.actual_ignition ||
          ["GO", "FIRING", "OBSERVING", "UNDERWAY", "COOLING", "COMPLETE"].includes(publicMissionStatus);
        const narration = words && !(hasFiring && words === "Mission Control is quiet. No firing has been called.")
          ? words : missionRecord.mission_id
            ? [missionRecord.mission_name || "Saved mission", publicMissionStatus].join(" · ")
            : "No mission has been loaded.";
        $("narration").textContent = "GENE: " + narration;
        const journal = $("missionNarrationJournal");
        const journalMission = missionRecord.mission_id || "";
        if (journal.dataset.missionId !== journalMission) {
          journal.dataset.missionId = journalMission;
          journal.dispatchEvent(new Event("mission-change"));
        }
        $("firingMeasurements").hidden = !!savedNotesMission || !missionRecord.mission_id;
        $("operatorMissionStatus").textContent = publicMissionStatus;
        const states = {
          'NO-GO':['PLANNED','GO','HOLD'], HOLD:['PLANNED','GO','NO-GO'],
          'RESUME COUNT':['HOLD'], SCRUB:['PLANNED','GO','NO-GO','HOLD'],
          'CONFIRM IGNITION':['GO'], ABORT:['GO','FIRING','OBSERVING','UNDERWAY','COOLING'],
          COOLING:['FIRING','OBSERVING','UNDERWAY'], COMPLETE:['COOLING'],
          'NEW MISSION':['SCRUBBED','ABORTED','COMPLETE']
        };
        commandButtons.forEach(button => button.disabled = planSaving || !COMMANDS_ENABLED || !states[button.dataset.command]?.includes(publicMissionStatus));
        updateLaunchAvailability();
      }
      async function bridgeFetch(url, options = {}) {
        const clearance = await fetch('/mission-control/clearance.php', {cache:'no-store', credentials:'same-origin'});
        let grant;
        try { grant = await clearance.json(); }
        catch (_) { throw new Error('SiteGround operator clearance could not be verified.'); }
        if (!clearance.ok || !grant.ok || !grant.token) throw new Error(grant.error || 'Operator clearance unavailable.');
        return fetch(url, {...options, cache:'no-store', headers:{...options.headers, Authorization:'Bearer ' + grant.token}});
      }
      async function bridgeRequest(url, options) {
        const response = await bridgeFetch(url, options);
        const result = await response.json();
        if (result.mission_record) syncMission(result.mission_record);
        if (!response.ok || result.ok === false) throw new Error(result.error || 'Bridge request failed.');
        return result;
      }
      const measurements = window.GeneFiringMeasurements;
      const maxAge = window.GeneTemperature.MAX_AGE_MS;
      const activeFiring = () => ["FIRING", "OBSERVING", "UNDERWAY"].includes(missionRecord.mission_status);
      const targetKey = () => "gene-finish-target:" + missionRecord.mission_id;
      let captureBusy = false;
      let captureRetry = null;
      let previousReference = null;
      let currentReference = null;
      let lastForecast = null;
      let pendingForecast = null;
      let forecastBusy = false;
      let coneRecorded = false;
      let measurementHistoryReady = false;

      function restoreMeasurements(notes) {
        const records = notes.map(note => note.measurement).filter(Boolean);
        const reference = records.filter(record => record.kind === "reference").slice(-2);
        currentReference = reference.at(-1) ?? null;
        previousReference = reference.at(-2) ?? null;
        lastForecast = records.findLast(record => record.kind === "forecast") ?? null;
        coneRecorded = records.some(record => record.kind === "cone");
        measurementHistoryReady = true;
      }

      function resetMeasurements() {
        $("referenceTemperature").value = "";
        $("coneObserved").value = "";
        $("finishTarget").value = measurements.readLocal(targetKey()) ?? "";
        $("measurementStatus").textContent = "";
        $("finishEstimate").textContent = "";
        captureRetry = previousReference = currentReference = lastForecast = pendingForecast = null;
        coneRecorded = false;
        measurementHistoryReady = false;
      }

      function readingTime(at) {
        return new Date(at).toISOString();
      }

      async function currentProbe() {
        const response = await fetch("/gene/kiln_watch_latest.json", {
          cache: "no-store", signal: AbortSignal.timeout(8000)
        });
        if (!response.ok) throw new Error("The GREEN_0 feed is unavailable.");
        const sample = measurements.probeSample(await response.json(), window.GeneTemperature.evidenceTime);
        return sample && Date.now() - sample.at <= maxAge ? sample : null;
      }

      async function cameraFrame() {
        const startedAt = Date.now();
        const response = await bridgeFetch("http://127.0.0.1:8765/camera.jpg", {
          signal: AbortSignal.timeout(20000)
        });
        if (!response.ok || !response.headers.get("Content-Type")?.startsWith("image/jpeg")) {
          throw new Error("The local camera bridge did not return a frame.");
        }
        const blob = await response.blob();
        const at = Date.now();
        const frame = await createImageBitmap(blob);
        try {
          const canvas = document.createElement("canvas");
          const longest = Math.max(frame.width, frame.height);
          const context = canvas.getContext("2d");
          const maxPhotoLength = 280000;
          const minEdge = 256;
          let edge = Math.min(1440, longest);
          while (true) {
            const scale = edge / longest;
            canvas.width = Math.max(1, Math.round(frame.width * scale));
            canvas.height = Math.max(1, Math.round(frame.height * scale));
            context.drawImage(frame, 0, 0, canvas.width, canvas.height);
            for (const quality of [0.85, 0.65]) {
              const photo = canvas.toDataURL("image/jpeg", quality).split(",")[1];
              if (photo && photo.length <= maxPhotoLength) return {photo, at, startedAt};
            }
            if (edge <= minEdge) break;
            edge = Math.max(minEdge, Math.floor(edge * 0.75));
          }
          throw new Error("The camera frame could not be compressed to the firing-note size limit.");
        } finally {
          frame.close();
        }
      }

      async function saveMeasurement(kind) {
        const id = missionRecord.mission_id;
        if (savedNotesMission || !id || captureBusy) return;
        const input = $("referenceTemperature");
        const temp = input.valueAsNumber;
        const source = $("referenceSource").value;
        const observed = $("coneObserved").value.trim();
        if (kind === "reference" && (!Number.isFinite(temp) || temp < -459.67)) {
          $("measurementStatus").textContent = "Enter the instrument reading in °F.";
          return;
        }
        if (kind === "cone" && !observed) {
          $("measurementStatus").textContent = "Enter the witness cone and shelf you observed.";
          return;
        }
        const signature = JSON.stringify([id, kind, temp, source, observed]);
        captureBusy = true;
        const buttons = ["capturePair", "saveReference", "saveCone"].map($);
        buttons.forEach(button => button.disabled = true);
        $("measurementStatus").textContent = "Saving firing evidence…";
        try {
          if (captureRetry?.signature !== signature) {
            const at = Date.now();
            let text, photo, reference;
            if (kind === "cone") {
              text = "Witness cone observation at " + readingTime(at) + "\n" + observed;
            } else {
              const [frame, before] = await Promise.all([
                kind === "camera" ? cameraFrame() : null,
                currentProbe().catch(() => null)
              ]);
              const after = frame ? await currentProbe().catch(() => null) : null;
              const anchor = frame?.at ?? at;
              const probe = [before, after].filter(Boolean)
                .filter(sample => Math.abs(sample.at - anchor) <= maxAge)
                .sort((a, b) => Math.abs(a.at - anchor) - Math.abs(b.at - anchor))[0];
              text = frame
                ? "Camera request " + readingTime(frame.startedAt) + "; frame received " + readingTime(frame.at)
                : source + " instrument reading " + temp + "°F at " + readingTime(at);
              if (frame && Number.isFinite(temp)) text += "\nOperator-entered " + source + " reading " + temp + "°F";
              text += probe ? "\nGREEN_0 raw " + probe.temp + "°F; evidence generated " + readingTime(probe.at) +
                " (" + Math.round(Math.abs(probe.at - anchor) / 1000) + " sec apart)." +
                (probe.temp >= measurements.GREEN_LIMIT_F ? " At or above observed probe limit." : "")
                : "\nNo fresh GREEN_0 evidence near this reading.";
              photo = frame?.photo;
              if (!frame) reference = {at, temp, source};
            }
            const measurement = {kind, ...reference};
            captureRetry = {signature, reference, payload: {mission_id:id, note_id:crypto.randomUUID(), text, photo, measurement}};
          }
          if (missionRecord.mission_id !== id) return;
          const record = captureRetry;
          await notesRequest("POST", record.payload, id);
          if (missionRecord.mission_id !== id) return;
          if (record.reference) {
            previousReference = currentReference;
            currentReference = record.reference;
          }
          if (kind === "cone") coneRecorded = true;
          captureRetry = null;
          if (kind === "cone") $("coneObserved").value = "";
          else if (input.valueAsNumber === temp) input.value = "";
          $("measurementStatus").textContent = "Saved with this mission.";
          await refreshNotes();
          refreshForecast();
        } catch (error) {
          if (missionRecord.mission_id === id) $("measurementStatus").textContent = error.message;
        } finally {
          captureBusy = false;
          buttons.forEach(button => button.disabled = false);
        }
      }

      async function refreshForecast() {
        const target = $("finishTarget").valueAsNumber;
        const id = missionRecord.mission_id;
        const status = $("finishEstimate");
        if (!id || !measurementHistoryReady || savedNotesMission || forecastBusy || document.hidden ||
            $("firingMeasurements").closest("[data-mc-page]").hidden) return;
        if (!activeFiring()) {
          status.textContent = "Finish estimates run while the mission is firing.";
          return;
        }
        if (coneRecorded || !Number.isFinite(target)) {
          status.textContent = coneRecorded ? "Witness cone observation recorded." : "Enter the estimated cone endpoint.";
          return;
        }
        forecastBusy = true;
        try {
          let sample = await currentProbe().catch(() => null);
          if (missionRecord.mission_id !== id || !activeFiring() ||
              coneRecorded || $("finishTarget").valueAsNumber !== target) return;
          let source = "GREEN_0";
          let allowedAge = maxAge;
          const now = Date.now();
          if (currentReference && previousReference?.source === currentReference.source &&
              now - currentReference.at <= 300000 && currentReference.at - previousReference.at >= 60000) {
            sample = {...currentReference, rate: (currentReference.temp - previousReference.temp) *
              3600000 / (currentReference.at - previousReference.at)};
            source = currentReference.source;
            allowedAge = 300000;
          }
          const eta = measurements.estimate(sample, target, source, now, allowedAge);
          if (!eta) {
            status.textContent = target >= measurements.GREEN_LIMIT_F
              ? "For this target, record two recent readings from the same reference instrument, at least one minute apart."
              : "Waiting for a fresh reading with a positive rate below the target.";
          } else {
            status.textContent = "Estimated " + new Date(eta).toLocaleString() + " at " +
              Math.round(sample.rate) + "°F/hr from " + source + ".";
          }
          if (pendingForecast) {
            await notesRequest("POST", pendingForecast.payload, id);
            if (missionRecord.mission_id !== id) return;
            lastForecast = pendingForecast;
            pendingForecast = null;
          }
          if (!eta || (lastForecast?.at === sample.at && lastForecast.target === target && lastForecast.source === source)) return;
          if (missionRecord.mission_id !== id || !activeFiring() || coneRecorded || $("finishTarget").valueAsNumber !== target) return;
          const text = "Finish estimate from " + source + " at " + readingTime(sample.at) +
            "\n" + sample.temp + "°F at " + Math.round(sample.rate) + "°F/hr. Target " + target +
            "°F. Estimated arrival " + readingTime(eta) + " if the current rate continues.";
          const measurement = {kind:"forecast", at:sample.at, source, target};
          pendingForecast = {...measurement, payload:{mission_id:id, note_id:crypto.randomUUID(), text, measurement}};
          await notesRequest("POST", pendingForecast.payload, id);
          if (missionRecord.mission_id !== id) return;
          lastForecast = pendingForecast;
          pendingForecast = null;
          await refreshNotes();
        } catch (_) {
          if (missionRecord.mission_id === id) status.textContent += " Estimate history could not be saved. Retrying.";
        } finally {
          forecastBusy = false;
        }
      }

      $("capturePair").addEventListener("click", () => saveMeasurement("camera"));
      $("saveReference").addEventListener("click", () => saveMeasurement("reference"));
      $("saveCone").addEventListener("click", () => saveMeasurement("cone"));
      $("finishTarget").addEventListener("change", () => {
        if (!missionRecord.mission_id) return;
        const value = $("finishTarget").valueAsNumber;
        measurements.writeLocal(targetKey(), Number.isFinite(value) ? value : null);
        refreshForecast();
      });
      window.setInterval(refreshForecast, 15000);

      async function sendMissionCommand(command) {
        if (!COMMANDS_ENABLED || planSaving) return;
        if (['GO', 'RESUME COUNT', 'CONFIRM IGNITION'].includes(command) && (missionRecord.preflight_target !== buildPreflightTarget() || new Date(missionRecord.planned_ignition).getTime() !== new Date($("launchTime").value).getTime() || missionRecord.mission_name !== ($("missionName").value.trim() || 'Unnamed firing mission'))) {
          throw new Error('The plan has changed. Publish it and run preflight before proceeding.');
        }
        const result = await bridgeRequest('http://127.0.0.1:8765/mission-command', {
          method:'POST', headers:{'Content-Type':'application/json'},
          body:JSON.stringify({...missionVersion, command, reason:$("decisionReason").value.trim(),
            human_present:$("humanPresent").checked, ack_limitations:$("ackLimitations").checked})
        });
        if (command === 'NEW MISSION') {
          document.querySelectorAll('input,textarea,select').forEach(field => {
            if (field.type === 'checkbox' || field.type === 'radio') field.checked = false;
            else field.value = '';
          });
          $("sitterFitted").checked = true;
          $("planFeedback").textContent = "Save the new plan to publish the countdown.";
          geneReadiness = 'NOT READY'; lastPreflightPayload = null; geneLimitations = [];
          renderReadiness(); syncKilnLogic(); updateCountdown();
        }
        if (!result.mission_record) $("narration").textContent = "GENE: Decision recorded.";
      }
      let geneReadiness = "NOT READY";
      let geneLimitations = [];
      let lastPreflightPayload = null;
      let publicMissionStatus = "PLANNED";

      function pad(value) {
        return String(value).padStart(2, "0");
      }

      const planInputs = [...document.querySelectorAll('[data-mc-page="firing-plan"] input, [data-mc-page="firing-plan"] textarea')];
      const planKey = () => 'gene-plan-v1:' + $("savePlan").dataset.owner;
      const planVersion = () => JSON.stringify(missionVersion);
      let countdownTime = "";
      const canPlan = () => COMMANDS_ENABLED && !savedNotesMission &&
        publicMissionStatus === "PLANNED" && !missionRecord.actual_ignition;
      function savedPlan() {
        const plan = JSON.parse(localStorage.getItem(planKey()));
        return plan?.version === planVersion() ? plan : null;
      }
      function restorePlan() {
        if (!canPlan()) return;
        try {
          const plan = savedPlan();
          if (!plan) return;
          for (const field of planInputs) {
            const value = plan.fields[field.id];
            if (typeof value === "boolean" && field.matches('[type=checkbox],[type=radio]')) field.checked = value;
            else if (typeof value === "string" && !field.matches('[type=checkbox],[type=radio]')) field.value = value;
          }
          const when = new Date(plan.time);
          $("launchTime").value = new Date(when.getTime() - when.getTimezoneOffset()*60000).toISOString().slice(0,16);
          $("planFeedback").textContent = "Local draft restored. Save Plan to publish it.";
          syncKilnLogic();
        } catch {
          $("planFeedback").textContent = "Cannot read the local plan. Check browser storage.";
        }
      }
      $("savePlan").addEventListener("click", async () => {
        if (!canPlan() || $("savePlan").disabled) return;
        const errors = missionValidationErrors();
        const time = new Date($("launchTime").value);
        if (!(time.getTime() > Date.now())) errors.push("Choose a future ignition time.");
        renderMissionValidation(errors);
        if (errors.length) return;
        const snapshot = () => Object.fromEntries(planInputs.map(field => [field.id,
          field.matches('[type=checkbox],[type=radio]') ? field.checked : field.value]));
        const fields = snapshot();
        const version = planVersion();
        const draft = JSON.stringify({version, fields, time:time.toISOString()});
        let draftStored = false;
        try {
          localStorage.setItem(planKey(), draft);
          draftStored = true;
        } catch { /* Browser storage is optional; the bridge is authoritative. */ }
        planSaving = true;
        geneReadiness = "NOT READY";
        lastPreflightPayload = null;
        geneLimitations = [];
        $("ackLimitations").checked = false;
        renderReadiness();
        commandButtons.forEach(button => button.disabled = true);
        $("planFeedback").textContent = "Publishing the planned countdown…";
        try {
          const result = await publishPublicMission("PLANNED", "Mission planned. Awaiting preflight and operator decision.");
          if (!result.mission_record || result.mission_record.mission_status !== "PLANNED" ||
              Date.parse(result.mission_record.planned_ignition) !== time.getTime()) {
            throw new Error("The published plan could not be verified.");
          }
          try {
            if (localStorage.getItem(planKey()) === draft) localStorage.removeItem(planKey());
          } catch { /* The confirmed bridge record takes priority. */ }
          $("planFeedback").textContent = JSON.stringify(snapshot()) === JSON.stringify(fields)
            ? "Plan published. The public countdown is scheduled. Run preflight separately."
            : "Plan published. New edits are unsaved; save again to update the countdown.";
        } catch (error) {
          $("planFeedback").textContent = "Publication not verified. " +
            (draftStored ? "A local draft was retained. " : "") + error.message;
        } finally {
          planSaving = false;
          syncMission(missionRecord);
          updateLaunchAvailability();
        }
      });
      for (const field of planInputs) field.addEventListener("input", () => {
        if (!canPlan()) return;
        $("planFeedback").textContent = "Unsaved changes. The clock uses the last saved time.";
        geneReadiness = "NOT READY";
        lastPreflightPayload = null;
        geneLimitations = [];
        $("ackLimitations").checked = false;
        renderReadiness();
      });

      function updateCountdown() {
        const counting = ["PLANNED", "GO"].includes(publicMissionStatus) && !missionRecord.actual_ignition;
        const raw = counting && Number.isFinite(Date.parse(countdownTime)) ? countdownTime : "";
        $("clockLabel").textContent = !counting ? "Countdown inactive · " + publicMissionStatus :
          !raw ? "No countdown scheduled" : Date.parse(raw) > Date.now() ?
          "T-minus · " + new Date(raw).toLocaleString() : publicMissionStatus === "GO" ?
          "T-minus zero · Awaiting operator confirmation of ignition" : "T-minus zero · Awaiting GO";

        if (!raw) {
          ["days", "hours", "minutes", "seconds"].forEach((id) => $(id).textContent = "00");
          return;
        }

        const delta = Math.max(0, new Date(raw).getTime() - Date.now());
        const totalSeconds = Math.ceil(delta / 1000);

        $("days").textContent = pad(Math.floor(totalSeconds / 86400));
        $("hours").textContent = pad(Math.floor((totalSeconds % 86400) / 3600));
        $("minutes").textContent = pad(Math.floor((totalSeconds % 3600) / 60));
        $("seconds").textContent = pad(totalSeconds % 60);
      }

      function setStatus(key, state, label) {
        const row = statusRows.find((item) => item.dataset.key === key);
        if (!row) return;

        row.classList.remove("ok", "limit", "block");
        const normalized = String(state || "").toUpperCase();

        if (normalized === "OK") row.classList.add("ok");
        if (normalized === "LIMIT") row.classList.add("limit");
        if (normalized === "BLOCK") row.classList.add("block");

        row.querySelector(".check-status").textContent = label || normalized || "WAIT";
      }

      function selectedPoorBoyAtmosphere() {
        const selected = document.querySelector('input[name="poorBoyAtmosphere"]:checked');
        return selected ? selected.value : "";
      }

      function syncKilnLogic() {
        $("poorBoyAtmosphereBox").classList.toggle("show", $("kilnPoorBoy").checked);
      }

      function missionValidationErrors() {
        const errors = [];

        if (!$("missionTarget").value.trim()) errors.push("Mission target / purpose is required.");
        if (!$("launchTime").value.trim()) errors.push("Planned ignition time is required.");
        if (!$("missionName").value.trim()) errors.push("Firing name is required.");
        if (!$("targetHeatwork").value.trim()) errors.push("Target heat-work is required.");

        const richie = $("kilnRichie").checked;
        const poorBoy = $("kilnPoorBoy").checked;

        if (!richie && !poorBoy) {
          errors.push("Select at least one kiln: Richie and/or Poor Boy.");
        }

        if (poorBoy && !selectedPoorBoyAtmosphere()) {
          errors.push("Poor Boy requires one atmosphere: oxidation or reduction.");
        }

        return errors;
      }

      function renderMissionValidation(errors) {
        const box = $("missionValidation");

        if (!errors.length) {
          box.classList.remove("show");
          box.textContent = "";
          return;
        }

        box.classList.add("show");
        box.textContent = errors.join(" ");
      }

      function selectedSitterRequirement() {
        return $("sitterNotFitted").checked && !$("sitterFitted").checked ? "not_fitted" : "required";
      }

      function buildPreflightTarget() {
        const kilns = [];
        if ($("kilnRichie").checked) kilns.push("Richie - Electric - Oxidation");
        if ($("kilnPoorBoy").checked) kilns.push(`Poor Boy - Gas - ${selectedPoorBoyAtmosphere()}`);
        return [$("missionTarget").value.trim(), `Target heat-work: ${$("targetHeatwork").value.trim()}`, `Kiln assignment: ${kilns.join("; ")}`, `Kiln sitter: ${selectedSitterRequirement() === "not_fitted" ? "not fitted" : "raised confirmation required"}`].join(" | ");
      }

      function publicPreflightItems(payload) {
        const checks = Array.isArray(payload?.checks) ? payload.checks : [];

        return checks.map((check) => {
          const status = String(check?.status ?? check?.state ?? "").toUpperCase();
          const ok = check?.ok === true || status === "OK";

          return {
            name: String(check?.name ?? "Preflight condition"),
            label: String(check?.name ?? "Preflight condition"),
            ok
          };
        });
      }

      function buildPublicMissionRecord(status, narration) {
        const rawLaunch = $("launchTime").value.trim();
        let plannedIgnition = rawLaunch || null;

        if (rawLaunch) {
          const parsed = new Date(rawLaunch);
          if (!Number.isNaN(parsed.getTime())) {
            plannedIgnition = parsed.toISOString();
          }
        }

        return {
          ...missionVersion,
          plan_fields: Object.fromEntries([...document.querySelectorAll('input[id],textarea[id],select[id]')]
            .filter(field => !['humanPresent','ackLimitations','decisionReason','firingNote','firingNoteStage'].includes(field.id) && field.type !== 'file')
            .map(field => [field.id, {value:field.value, checked:field.checked === true}])),
          preflight_target: buildPreflightTarget(),
          human_present: $("humanPresent").checked,
          ack_limitations: $("ackLimitations").checked,
          mission_name: $("missionName").value.trim() || "Unnamed firing mission",
          target: $("missionTarget").value.trim(),
          planned_ignition: plannedIgnition,
          readiness: geneReadiness,
          mission_status: status || publicMissionStatus || "PLANNED",
          preflight: publicPreflightItems(lastPreflightPayload),
          limitations: Array.isArray(geneLimitations) ? geneLimitations : [],
          narration: narration || "Mission Control is quiet. No firing has been called."
        };
      }

      async function publishPublicMission(status, narration) {
        const record = buildPublicMissionRecord(status, narration);

        return bridgeRequest(MISSION_PUBLISH_URL, {
          method: "POST", headers: {"Content-Type":"application/json"}, body: JSON.stringify(record)
        });
      }

      function updateLaunchAvailability() {
        const humanPresent = $("humanPresent").checked;
        const missionValid = missionValidationErrors().length === 0;

        let enabled = humanPresent && missionValid;

        if (geneReadiness === "READY") {
          // no extra GENE gate
        } else if (geneReadiness === "READY WITH LIMITATIONS") {
          enabled = enabled && $("ackLimitations").checked;
        } else {
          enabled = false;
        }

        const requestPending = planSaving || preflightInProgress || launchInProgress;
        $("savePlan").disabled = !canPlan() || requestPending;
        $("evaluateButton").disabled = !COMMANDS_ENABLED || requestPending ||
          !["PLANNED", "NO-GO", "HOLD"].includes(publicMissionStatus);
        $("launchButton").disabled = !COMMANDS_ENABLED || requestPending || !enabled ||
          !["PLANNED", "NO-GO"].includes(publicMissionStatus);
      }

      function showLaunchFeedback(message) {
        const feedback = $("launchFeedback");
        feedback.textContent = message;
        feedback.hidden = !message;
      }

      function renderReadiness() {
        $("limitations").classList.remove("show");
        $("ackBox").classList.remove("show");

        if (geneReadiness === "READY") {
          $("readiness").textContent = "READY";
          $("readiness").style.color = "var(--gene-green)";
        } else if (geneReadiness === "READY WITH LIMITATIONS") {
          $("readiness").textContent = "READY WITH LIMITATIONS";
          $("readiness").style.color = "var(--gene-amber)";
          $("limitations").classList.add("show");
          $("ackBox").classList.add("show");
          $("limitationsList").textContent = geneLimitations.length
            ? geneLimitations.join("; ")
            : "One or more non-critical mission conditions remain unresolved.";
        } else {
          $("readiness").textContent = "NOT READY";
          $("readiness").style.color = "var(--gene-red)";
        }

        updateLaunchAvailability();
      }

      function normalizeChecks(payload) {
        const mapped = {};
        const checks = Array.isArray(payload.checks) ? payload.checks : [];

        for (const check of checks) {
          const name = String(check.name || "").toUpperCase();
          if (name === "KILN SITTER POSITION") mapped.kiln_sitter_position = check;
          else if (name.includes("KILN") || name.includes("PROBE")) mapped.kiln_probe_data = check;
          else if (name.includes("CAMERA NETWORK")) mapped.camera_network = check;
          else if (name.includes("CAMERA STREAM")) mapped.camera_stream = check;
          else if (name.includes("AUDIO")) mapped.audio_stream = check;
          else if (name.includes("LOCAL EVENT")) mapped.local_event_storage = check;
          else if (name.includes("MEMORY") || name.includes("COMPARISON")) mapped.memory_comparison = check;
          else if (name.includes("PUBLIC TRANSMISSION")) mapped.public_transmission = check;
        }

        return mapped;
      }

      async function runPreflight() {
        if ($("evaluateButton").disabled) return;
        showLaunchFeedback("");
        syncKilnLogic();

        const errors = missionValidationErrors();
        renderMissionValidation(errors);

        if (errors.length) {
          geneReadiness = "NOT READY";
          renderReadiness();
          $("narration").innerHTML =
            `<strong>GENE:</strong> Mission definition is incomplete. Mission Control requires the firing profile and kiln assignment before preflight.`;
          return;
        }

        const target = buildPreflightTarget();
        const planName = $("missionName").value;
        const planTime = $("launchTime").value;

        statusRows.forEach((row) => {
          row.classList.remove("ok", "limit", "block");
          row.querySelector(".check-status").textContent = "WAIT";
        });

        $("readiness").textContent = "CHECKING...";
        $("readiness").style.color = "var(--gene-muted)";
        preflightInProgress = true;
        updateLaunchAvailability();

        try {
          const url = new URL(PREFLIGHT_URL);
          url.searchParams.set("target", target);
          const sitterRequirement = selectedSitterRequirement();
          url.searchParams.set("sitter_requirement", sitterRequirement);

          const payload = await bridgeRequest(url);
          if (target !== buildPreflightTarget() || planName !== $("missionName").value || planTime !== $("launchTime").value) throw new Error('The firing plan changed during preflight. Run it again for the current plan.');
          // An older COSMO bridge must never silently omit this readiness check.
          const sitterCheck = payload.checks?.find(check => check.name === "KILN SITTER POSITION");
          if (payload.sitter_readiness_version !== 1 || payload.sitter_requirement !== sitterRequirement || !sitterCheck) {
            const detail = "COSMO sitter readiness update is required; sitter position has not been verified for this preflight.";
            payload.checks = [...(Array.isArray(payload.checks) ? payload.checks : []).filter(check => check.name !== "KILN SITTER POSITION"),
              {name:"KILN SITTER POSITION", ok:false, status:"LIMIT", critical:false, detail}];
            payload.limitations = [...(Array.isArray(payload.limitations) ? payload.limitations : []), detail];
            if (payload.readiness === "READY") payload.readiness = "READY WITH LIMITATIONS";
          }
          lastPreflightPayload = payload;
          const mapped = normalizeChecks(payload);

          for (const row of statusRows) {
            const check = mapped[row.dataset.key];
            if (!check) {
              setStatus(row.dataset.key, "BLOCK", "NO DATA");
              continue;
            }

            const state = String(
              check.status || check.state || (check.ok === true ? "OK" : "BLOCK")
            ).toUpperCase();

            setStatus(row.dataset.key, state, check.applicable === false ? "N/A" : state);
            row.title = String(check.detail || "");
          }

          geneReadiness = String(
            payload.readiness || payload.gene_readiness || "NOT READY"
          ).toUpperCase();

          geneLimitations = Array.isArray(payload.limitations) ? payload.limitations : [];
          renderReadiness();

          let publicNarration = "";

          if (geneReadiness === "READY") {
            publicNarration = "Preflight complete. I am ready to observe. The GO / NO-GO decision remains yours.";
          } else if (geneReadiness === "READY WITH LIMITATIONS") {
            publicNarration = "I can observe this mission, but stated limitations remain.";
          } else {
            publicNarration = "I am not ready. One or more required witnessing conditions are unavailable.";
          }

          $("narration").innerHTML = `<strong>GENE:</strong> ${publicNarration}`;

          publicMissionStatus = missionRecord.mission_status || "PLANNED";
        $("firingMeasurements").hidden = !!savedNotesMission || !missionRecord.mission_id;

          showLaunchFeedback("Saving preflight results…");
          try {
            const version = planVersion();
            const published = await publishPublicMission(publicMissionStatus, publicNarration);
            if (published.mission_record) {
              try {
                if (JSON.parse(localStorage.getItem(planKey()))?.version === version) localStorage.removeItem(planKey());
              } catch { /* Storage may be disabled. The bridge record takes priority. */ }
              $("planFeedback").textContent = "Plan published with preflight results.";
            }
            showLaunchFeedback("");
            $("narration").innerHTML += '<br>Public mission record transmitted and verified.';
          } catch (publishError) {
            geneReadiness = "NOT READY";
            renderReadiness();
            showLaunchFeedback("Could not finish saving preflight results. " + publishError.message);
            $("narration").innerHTML +=
              `<br><br><span style="color:var(--gene-amber);">Public transmission failed: ${publishError.message}</span>`;
          }
        } catch (error) {
          geneReadiness = "NOT READY";
          renderReadiness();
          $("narration").innerHTML =
            `<strong>GENE:</strong> Mission Control could not reach the local preflight bridge. ${error.message}`;
          showLaunchFeedback("Preflight failed. " + error.message);
        } finally {
          preflightInProgress = false;
          updateLaunchAvailability();
        }
      }

      $("evaluateButton").addEventListener("click", runPreflight);
      $("ackLimitations").addEventListener("change", updateLaunchAvailability);
      $("humanPresent").addEventListener("change", updateLaunchAvailability);

      ["missionName", "missionTarget", "targetHeatwork", "kilnRichie", "kilnPoorBoy", "sitterFitted", "sitterNotFitted"].forEach(id => {
        ["input", "change"].forEach(event => $(id).addEventListener(event, () => {
          syncKilnLogic(); renderMissionValidation([]); updateLaunchAvailability();
        }));
      });

      document.querySelectorAll('input[name="poorBoyAtmosphere"]').forEach((radio) => {
        radio.addEventListener("change", () => {
          renderMissionValidation([]);
          updateLaunchAvailability();
        });
      });

      document.querySelectorAll('input[name="sitterRequirement"]').forEach(radio => radio.addEventListener("change", () => {
        geneReadiness = "NOT READY"; lastPreflightPayload = null; geneLimitations = [];
        $("ackLimitations").checked = false;
        renderReadiness();
      }));

      $("launchTime").addEventListener("change", () => {
        updateCountdown();
        renderMissionValidation([]);
        updateLaunchAvailability();
      });

      $("launchButton").addEventListener("click", async () => {
        if ($("launchButton").disabled) return;
        launchInProgress = true;
        updateLaunchAvailability();
        showLaunchFeedback("Recording GO…");
        try {
          await sendMissionCommand('GO');
          if (publicMissionStatus === "GO") {
            showLaunchFeedback("GO recorded. Open Mission Status to confirm ignition.");
          } else {
            showLaunchFeedback("Check Mission Status to verify the GO decision.");
          }
        } catch (error) {
          $("narration").textContent = error.message;
          showLaunchFeedback(error.message);
        } finally {
          launchInProgress = false;
          updateLaunchAvailability();
        }
      });
      commandButtons.forEach(button => button.addEventListener('click', async () => {
        if (button.disabled) return;
        try { await sendMissionCommand(button.dataset.command); }
        catch (error) { $("narration").textContent = error.message; }
      }));
      async function connectBridge() {
        try {
          await bridgeRequest('http://127.0.0.1:8765/health');
          const state = await bridgeRequest('http://127.0.0.1:8765/mission-state');
          COMMANDS_ENABLED = true;
          const record = state.mission_record || {};
          $("missionName").value = record.mission_name || '';
          $("missionTarget").value = record.target || '';
          if (record.planned_ignition) {
            const when = new Date(record.planned_ignition);
            if (!Number.isNaN(when.getTime())) $("launchTime").value = new Date(when.getTime() - when.getTimezoneOffset()*60000).toISOString().slice(0,16);
          }
          Object.entries(record.plan_fields || {}).forEach(([id, saved]) => {
            const field = $(id);
            if (field && !['humanPresent','ackLimitations','decisionReason','firingNote','firingNoteStage'].includes(id) && field.type !== 'file' && saved && typeof saved === 'object') {
              if (typeof saved.value === 'string') field.value = saved.value;
              field.checked = saved.checked === true;
            }
          });
          syncKilnLogic(); updateCountdown();
          syncMission(record);
          restorePlan();
          updateCountdown();
          $("clearanceStatus").textContent = 'Operator clearance verified. Local bridge connected.';
        } catch (error) {
          COMMANDS_ENABLED = false;
          $("evaluateButton").disabled = true;
          commandButtons.forEach(button => button.disabled = true);
          updateLaunchAvailability();
          $("clearanceStatus").textContent = 'Operator commands unavailable: ' + error.message;
        }
      }
      if (savedNotesMission) $("clearanceStatus").textContent = "Operator clearance verified. Viewing saved firing notes.";
      else connectBridge();

      window.setInterval(updateCountdown, 1000);
      syncKilnLogic();
      updateCountdown();
      renderReadiness();
    })();
  </script>

  <script src="/mission-control/sitter-alert.js?v=1" defer></script>
  <script src="/js/firing-broadcast.js?v=journal6" defer></script>
</body>
</html>

