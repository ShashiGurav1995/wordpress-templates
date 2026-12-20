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

# The category previews have their own WordPress installs and data. Keep each
# theme and its companion plugin in the matching branded project.
$storefronts = @{
    'Baby-safe-home-products-storefront'        = 'lullhaven-baby-safe-home/lullhaven/wp-content/themes/lullhaven'
    'Custom-phone-cases-and-accessories-shop'  = 'coverlore-phone-accessories/coverlore/wp-content/themes/coverlore'
    'DIY-repair-parts-catalogue'                = 'fettlebox-repair-parts/fettlebox/wp-content/themes/fettlebox'
    'Ethical-skincare-ingredients-store'        = 'orrisi-ethical-skincare/orrisi/wp-content/themes/orrisi'
    'Independent-board-games-shop'              = 'fableboard-game-shop/fableboard/wp-content/themes/fableboard'
    'Local-crafts-and-handmade-decor-shop'      = 'mossmorrow-craft-market/mossmorrow/wp-content/themes/mossmorrow'
    'Musician-accessories-niche-store'          = 'fretkeep-musician-accessories/fretkeep/wp-content/themes/fretkeep'
    'Outdoor-adventure-gear-niche-shop'         = 'cairnwild-outdoor-gear/cairnwild/wp-content/themes/cairnwild'
    'Second-hand-books-by-subject-store'        = 'spine-subject-books/wp-content/themes/spine-subject-books'
    'Specialty-baking-ingredients-store'         = 'crumbwright-baking-pantry/crumbwright/wp-content/themes/crumbwright'
    'Specialty-kitchen-tools-shop'              = 'panforge-kitchen-tools/panforge/wp-content/themes/panforge'
    'Zero-waste-bathroom-products-shop'         = 'morrow-bath/morrow/wp-content/themes/morrow-bath'
}
foreach ($name in $storefronts.Keys) {
    $path = $storefronts[$name]
    $theme = Split-Path -Leaf $path
    $content = Split-Path -Parent (Split-Path -Parent $path)
    Connect-TemplateDirectory "$name/wp-content/themes/$theme" $path
    $plugin = switch ($theme) {
        'orrisi'              { 'orrisi-ethical-skincare/orrisi-core' }
        'spine-subject-books' { '_shared/plugins/studio-inbox' }
        default               { "$content/plugins/$theme-core" }
    }
    Connect-TemplateDirectory "$name/wp-content/plugins/$(Split-Path -Leaf $plugin)" $plugin
    Connect-TemplateDirectory "$name/wp-content/plugins/woocommerce" '_shared/plugins/woocommerce'
}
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
