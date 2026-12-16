<?php
$title = 'License (AGPL-3.0)';
$description = 'GNU Affero General Public License v3.0 for NeuroScan.';
require 'includes/header.php';

$licenseText = '';
$repoLicense = __DIR__ . '/../LICENSE';
if (is_file($repoLicense)) {
    $raw = file_get_contents($repoLicense);
    if ($raw !== false && trim($raw) !== '') {
        $licenseText = $raw;
    }
}

if ($licenseText === '') {
    $licenseText = <<<'AGPL'
================================================================================
NeuroScan Browser Extension (Firefox, Edge, Chrome)
Copyright (C) 2026 jack — SatuRumah.net (https://saturumah.net)
Contact    : jack@saturumah.net
Web App    : https://neuro.saturumah.net
Repository : https://github.com/setuju/neuroscan-ext
================================================================================

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published
by the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <https://www.gnu.org/licenses/>.
AGPL;
}
?>
<div class="page-content glass">
  <h1>Software License (AGPL-3.0)</h1>
  <p style="color: var(--fg-muted); margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;">
    <em>Licensed under the GNU Affero General Public License, version 3 or later &middot; Repository: <a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener" aria-label="github.com/setuju/neuroscan-ext repository (opens in new tab)" style="color: var(--accent);">github.com/setuju/neuroscan-ext</a></em>
  </p>
  <pre style="white-space: pre-wrap; word-wrap: break-word; background: rgba(0, 0, 0, 0.35); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 0.75rem; padding: 1.25rem; color: #e2e8f0; font-size: 0.85rem; line-height: 1.55; max-height: 70vh; overflow: auto;"><?= htmlspecialchars($licenseText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
</div>
<?php require 'includes/footer.php'; ?>
