import os, re, shutil, subprocess, sys, datetime

B = os.path.dirname(os.path.abspath(__file__))
SITES = r'C:\wamp64\www\sites'
PHP = r'C:\wamp64\bin\php\php8.3.28\php.exe'
BACKUP = os.path.join(os.path.dirname(B), 'backup-' + datetime.datetime.now().strftime('%H%M%S'))
DRY = '--dry' in sys.argv

BRANDS = {
    'benchwren': dict(
        pkg='Benchwren', const='BENCHWREN_DIR', tags='inc/template-tags.php',
        funcs=['benchwren_logo_mark', 'benchwren_brand'],
        themes=[r'benchwren-hobby-kits\benchwren\wp-content\themes\benchwren'],
        default_icon='spark',
        icon_map=[('build-along|booking|session', 'video'), ('pricing|price|club', 'tag'), ('compare', 'columns'),
                  ('review', 'star'), ('build-notes|notes|blog|journal', 'notes'), ('track', 'truck'),
                  ('promise', 'shield'), ('shop|kits', 'bag')],
        word=('Bench', 'wren'), colors=('#1d2a24', '#e0562b'), font="'Young Serif', Georgia, serif", tag='HOBBY KITS · BUILD-ALONGS', tagc='#2f5d50',
    ),
    'brimloop': dict(
        pkg='Brimloop', const='BRIMLOOP_DIR', tags='inc/template-tags.php',
        funcs=['brimloop_logo_mark', 'brimloop_brand'],
        themes=[r'brimloop-refill-store\brimloop\wp-content\themes\brimloop',
                r'brimloop-refill-store-animated\brimloop\wp-content\themes\brimloop',
                r'brimloop-refill-store-animated\brimloop-core\wp-content\themes\brimloop'],
        default_icon='leaf',
        icon_map=[('consult|booking', 'calendar'), ('pricing|price|club', 'recycle'), ('compare', 'columns'),
                  ('review', 'star'), ('journal|blog', 'leaf'), ('track', 'truck'), ('promise|return', 'shield'),
                  ('shop|refills', 'bottle')],
        word=('Brim', 'loop'), colors=('#173b36', '#235848'), font="'DM Serif Display', Georgia, serif", tag='REFILL STORE · ZERO WASTE', tagc='#235848',
    ),
    'coverlore': dict(
        pkg='Coverlore', const='COVERLORE_DIR', tags='inc/template-tags.php',
        funcs=['coverlore_logo_mark', 'coverlore_brand'],
        themes=[r'coverlore-phone-accessories\coverlore\wp-content\themes\coverlore',
                r'coverlore-motion\coverlore\wp-content\themes\coverlore'],
        default_icon='spark',
        icon_map=[('studio|design|booking', 'pen'), ('pricing|price|pass', 'tag'), ('compare', 'columns'),
                  ('review', 'star'), ('journal|blog', 'notes'), ('track', 'truck'), ('warranty|return', 'shield'),
                  ('shop|cases', 'phone')],
        word=('Cover', 'lore'), colors=('#201e20', '#d9734e'), font="'DM Serif Display', Georgia, serif", tag='PHONE CASES · ACCESSORIES', tagc='#4c494b',
    ),
    'cairnwild': dict(
        pkg='Cairnwild', tags='inc/helpers.php',
        funcs=['cairnwild_logo_mark', 'cairnwild_logo'],
        themes=[r'cairnwild-outdoor-gear\cairnwild\wp-content\themes\cairnwild',
                r'cairnwild-outdoor-gear-animated\cairnwild-motion\wp-content\themes\cairnwild-motion'],
        word=('Cairn', 'wild'), colors=('#1b211e', '#e2622b'), font="Archivo, 'Helvetica Neue', Arial, sans-serif", tag='OUTDOOR OUTFITTERS', tagc='#4d7a5e',
    ),
}


def read(p):
    with open(p, encoding='utf-8', newline='') as f:
        return f.read()


def write(p, s):
    if DRY:
        print('   [dry] write', p)
        return
    os.makedirs(os.path.dirname(p), exist_ok=True)
    with open(p, 'w', encoding='utf-8', newline='') as f:
        f.write(s)


def chunks(src):
    """Split functions-new.php into {name: code} (function ... \n}\n), docblocks dropped."""
    out = {}
    for m in re.finditer(r'^function\s+(\w+)\s*\(.*?\n}\n', src, re.S | re.M):
        out[m.group(1)] = m.group(0)
    return out


def replace_func(code, name, new, nl):
    pat = re.compile(r'^function\s+' + re.escape(name) + r'\s*\(.*?' + re.escape(nl) + r'}' + re.escape(nl), re.S | re.M)
    if len(pat.findall(code)) != 1:
        raise SystemExit('cannot find unique %s' % name)
    return pat.sub(lambda m: new.replace('\n', nl), code, count=1)


def backup(theme_dir, rel):
    src = os.path.join(theme_dir, rel)
    if not os.path.exists(src):
        return
    dst = os.path.join(BACKUP, os.path.relpath(theme_dir, SITES), rel)
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    shutil.copy2(src, dst)


def render_mark(brand, fn):
    r = subprocess.run([PHP, os.path.join(B, 'render_mark.php'), os.path.join(B, brand, 'functions-new.php'), fn],
                       capture_output=True, text=True)
    if r.returncode:
        raise SystemExit(r.stderr)
    return r.stdout


def svg_files(brand, cfg):
    mark = render_mark(brand, cfg['funcs'][0])
    inner = re.sub(r'^<svg[^>]*>', '', mark)
    inner = re.sub(r'</svg>$', '', inner)
    fav = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">' + inner + '</svg>\n'
    a, b = cfg['word']
    ca, cb = cfg['colors']
    weight = ' font-weight="900" letter-spacing="-1.4"' if brand == 'cairnwild' else ' letter-spacing="-0.8"'
    italic = ' font-style="italic"' if brand == 'coverlore' else ''
    logo = ('<svg xmlns="http://www.w3.org/2000/svg" width="340" height="80" viewBox="0 0 340 80" role="img" aria-label="%s%s">\n'
            '  <title>%s%s</title>\n'
            '  <g transform="translate(4 8) scale(1.333)">%s</g>\n'
            '  <text x="82" y="44" font-family="%s" font-size="36"%s fill="%s">%s<tspan fill="%s"%s>%s</tspan></text>\n'
            '  <text x="83" y="64" font-family="\'DM Sans\', Figtree, Inter, system-ui, sans-serif" font-size="10.5" font-weight="800" letter-spacing="2.6" fill="%s">%s</text>\n'
            '</svg>\n') % (a, b, a, b, inner, cfg['font'], weight, ca, a, cb, italic, b, cfg['tagc'], cfg['tag'])
    return fav, logo


def rail_php(cfg, prefix):
    tpl = read(os.path.join(B, 'rail-brand-nav.php.tpl'))
    m = '\n'.join("\t\t'%s' => '%s'," % (k, v) for k, v in cfg['icon_map'])
    return tpl.replace('__PKG__', cfg['pkg']).replace('__MAP__', m).replace('__DEFAULT_ICON__', cfg['default_icon']).replace('__P__', prefix)


js = read(os.path.join(B, 'brand-nav.js'))
base_css = read(os.path.join(B, 'rail-base.css'))
for brand, cfg in BRANDS.items():
    new = chunks(read(os.path.join(B, brand, 'functions-new.php')))
    if brand == 'cairnwild':
        new.update(chunks(read(os.path.join(B, brand, 'fallback-new.php'))))
        css = read(os.path.join(B, brand, 'brand.css'))
        php = read(os.path.join(B, brand, 'brand-nav.php'))
    else:
        css = read(os.path.join(B, brand, 'brand.css')) + base_css
        php = rail_php(cfg, brand)
    fav, logo = svg_files(brand, cfg)
    for rel_theme in cfg['themes']:
        t = os.path.join(SITES, rel_theme)
        print('==', t)
        for rel in (cfg['tags'], 'functions.php', 'assets/img/logo.svg', 'assets/img/favicon.svg'):
            backup(t, rel)
        # 1. logo + brand (+ menu fallback) functions
        p = os.path.join(t, cfg['tags'])
        code = read(p)
        nl = '\r\n' if '\r\n' in code else '\n'
        for name, body in new.items():
            code = replace_func(code, name, body, nl)
        write(p, code)
        # 2. module include
        fp = os.path.join(t, 'functions.php')
        fcode = read(fp)
        if 'brand-nav.php' not in fcode:
            fnl = '\r\n' if '\r\n' in fcode else '\n'
            if brand == 'cairnwild':
                anchor = "require get_template_directory() . '/inc/seo.php';"
                line = "require get_template_directory() . '/inc/brand-nav.php';"
            else:
                anchor = "require_once %s . '/inc/seo.php';" % cfg['const']
                line = "require_once %s . '/inc/brand-nav.php';" % cfg['const']
            if fcode.count(anchor) != 1:
                raise SystemExit('anchor missing in ' + fp)
            fcode = fcode.replace(anchor, anchor + fnl + line)
            write(fp, fcode)
        # 3. new files
        write(os.path.join(t, 'inc', 'brand-nav.php'), php)
        write(os.path.join(t, 'assets', 'css', 'brand-nav.css'), css)
        write(os.path.join(t, 'assets', 'js', 'brand-nav.js'), js)
        write(os.path.join(t, 'assets', 'img', 'favicon.svg'), fav)
        write(os.path.join(t, 'assets', 'img', 'logo.svg'), logo)
        # 4. lint
        if not DRY:
            for rel in (cfg['tags'], 'functions.php', 'inc/brand-nav.php'):
                r = subprocess.run([PHP, '-l', os.path.join(t, rel)], capture_output=True, text=True)
                print('  ', r.stdout.strip().splitlines()[0] if r.stdout else r.stderr)
print('backup:', BACKUP)
