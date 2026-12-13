# Local WampServer previews share these bundled dependencies.
$ErrorActionPreference = 'Stop'
$workspace = Split-Path -Parent $PSScriptRoot
function Connect-TemplateDirectory($relativePath, $source) {
    $target = Join-Path $workspace $relativePath
    $origin = (Resolve-Path -LiteralPath (Join-Path $workspace $source)).Path
    if (!(Test-Path -LiteralPath $target)) {
        New-Item -ItemType Junction -Path $target -Target $origin | Out-Null
    }
}
Connect-TemplateDirectory 'mossmorrow-motion/wp-content/themes/mossmorrow' 'mossmorrow-craft-market/mossmorrow/wp-content/themes/mossmorrow'
Connect-TemplateDirectory 'mossmorrow-motion/wp-content/plugins/mossmorrow-core' 'mossmorrow-craft-market/mossmorrow/wp-content/plugins/mossmorrow-core'
Connect-TemplateDirectory 'orrisi-motion/wp-content/themes/orrisi' 'orrisi-ethical-skincare/orrisi/wp-content/themes/orrisi'
Connect-TemplateDirectory 'orrisi-motion/wp-content/plugins/orrisi-core' 'orrisi-ethical-skincare/orrisi-core'
Connect-TemplateDirectory 'spine-subject-books-motion/wp-content/themes/spine-subject-books' 'spine-subject-books/wp-content/themes/spine-subject-books'
Connect-TemplateDirectory 'seedlark-organic-garden-supply-animated/wp-content/themes/seedlark' 'seedlark-organic-garden-supply-animated/seedlark'
foreach ($project in Get-ChildItem -LiteralPath $workspace -Directory) {
    if ($project.Name -in 'old', '_shared') { continue }
    $entry = Get-ChildItem -Path "$($project.FullName)/*/wp-load.php" -File
    if (!$entry) { $entry = Get-Item -LiteralPath "$($project.FullName)/wp-load.php" -ErrorAction SilentlyContinue }
    if (!$entry) { continue }
    $site = $entry.DirectoryName.Substring($workspace.Length + 1)
    foreach ($plugin in Get-ChildItem -LiteralPath $project.FullName -Directory -Filter '*-core') {
        Connect-TemplateDirectory "$site/wp-content/plugins/$($plugin.Name)" "$($project.Name)/$($plugin.Name)"
    }
    if ($project.Name -notmatch '^(boomyard|cutrove|furrowkin|kitroam|resonest|rovefold|tutorplume|vowfern|wyndwares)-') {
        Connect-TemplateDirectory "$site/wp-content/plugins/woocommerce" '_shared/plugins/woocommerce'
    }
    if ($project.Name -match '^(spine-subject-books|rhythm-form-ergonomics)' -or $project.Name -eq 'luma-lore-keepsakes') {
        Connect-TemplateDirectory "$site/wp-content/plugins/studio-inbox" '_shared/plugins/studio-inbox'
    }
}
