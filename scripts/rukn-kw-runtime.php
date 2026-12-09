if (!defined('ABSPATH')) {
 return;
}

add_filter('pll_check_browser_language', '__return_false');
add_filter('pre_option_kayan_currency', 'rukn_kw_kwd');
add_filter('pre_option_currency', 'rukn_kw_kwd');
add_filter('pre_option_kayan_tax_rate', 'rukn_kw_tax0');
function rukn_kw_kwd($v)
{
 return 'KWD';
}
function rukn_kw_tax0($v)
{
 return '0';
}

add_action('wp_head', 'rukn_kw_head_min', 1);
function rukn_kw_head_min()
{
 $title = wp_get_document_title();
 $desc = '';
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 $is_en = (bool) preg_match('#/kw/en(/|$)#', $path);
 if (function_exists('is_front_page') && is_front_page() && !is_paged() && !$is_en) {
  $desc = 'شركة ركن التطور للخدمات المنزلية في الكويت: كشف تسربات، عزل، تكييف، سباكة، تنظيف ومكافحة حشرات في كل المحافظات. أسعار بالدينار الكويتي بعد المعاينة. تواصل عبر واتساب.';
 } elseif ($is_en && (preg_match('#/kw/en/?$#', $path) || (function_exists('is_page') && is_page(3819)))) {
  $desc = 'Rukn El Tatawer home services in Kuwait. Quotes in KWD after inspection. WhatsApp the Kuwait desk.';
 } elseif (function_exists('is_singular') && is_singular()) {
  $id = get_queried_object_id();
  $desc = (string) get_post_meta($id, 'rank_math_description', true);
  if ($desc === '') {
   $desc = wp_strip_all_tags((string) get_the_excerpt($id));
  }
 }
 $desc = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags((string) $desc), ENT_QUOTES, 'UTF-8')));
 if (function_exists('mb_substr')) {
  $desc = mb_substr($desc, 0, 160);
 }
 $url = rukn_kw_canonical('');
 echo '<title>' . esc_html($title) . '</title>' . "\n";
 if ($desc !== '') {
  echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
 }
 echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
 echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
 echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
 $pairs = rukn_kw_hreflang_pair($path);
 if ($pairs) {
  echo '<link rel="alternate" hreflang="ar" href="' . esc_url($pairs[0]) . '">' . "\n";
  echo '<link rel="alternate" hreflang="en" href="' . esc_url($pairs[1]) . '">' . "\n";
  echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($pairs[0]) . '">' . "\n";
 }
 echo '<style id="rukn-kw-hide-tel">a[href^="tel:"]{display:none!important}</style>' . "\n";
 echo '<style id="rukn-kw-home-fix">.acard:has(a[href*="/city/salmiya/"]),.acard:has(a[href*="/city/fintas/"]){display:none!important}.kayan-customer-ratings,.--YC-single-rating-box--,.--rating--widgets-title,.ratingServise--stars-value{display:none!important}</style>' . "\n";
}

function rukn_kw_hreflang_pair($path)
{
 $norm = '/' . trim((string) $path, '/') . '/';
 $norm = preg_replace('~/+~', '/', $norm);
 $ar = 'https://www.rukn-eltatawer.com/kw/';
 $en = 'https://www.rukn-eltatawer.com/kw/en/';
 $map = array(
  '/kw/' => array($ar, $en),
  '/kw/en/' => array($ar, $en),
  '/kw/about-us/' => array($ar . 'about-us/', $en . 'about/'),
  '/kw/en/about/' => array($ar . 'about-us/', $en . 'about/'),
  '/kw/contact-us/' => array($ar . 'contact-us/', $en . 'contact/'),
  '/kw/en/contact/' => array($ar . 'contact-us/', $en . 'contact/'),
  '/kw/privacy-policy/' => array($ar . 'privacy-policy/', $en . 'privacy/'),
  '/kw/en/privacy/' => array($ar . 'privacy-policy/', $en . 'privacy/'),
  '/kw/en/services/' => array($ar, $en . 'services/'),
  '/kw/en/service/' => array($ar, $en),
 );
 return isset($map[$norm]) ? $map[$norm] : ($norm === '/kw/' || strpos($norm, '/kw/en/') === 0 ? array($ar, $en) : null);
}

add_filter('rank_math/frontend/canonical', 'rukn_kw_canonical', 99);
add_filter('get_canonical_url', 'rukn_kw_canonical', 99);
function rukn_kw_canonical($url)
{
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 $path = preg_replace('~/+~', '/', '/' . trim($path, '/') . '/');
 if (preg_match('#^/kw/en(/|$)#', $path)) {
  return 'https://www.rukn-eltatawer.com' . $path;
 }
 $url = is_string($url) ? $url : '';
 $url = preg_replace('~^https://rukn-eltatawer\.com/kw~', 'https://www.rukn-eltatawer.com/kw', $url);
 if ($url === '' || $url === 'https://www.rukn-eltatawer.com/kw/') {
  return 'https://www.rukn-eltatawer.com' . ($path === '//' ? '/kw/' : $path);
 }
 return $url;
}

function rukn_kw_en_map()
{
 return array(
  '' => 3819,
  'about' => 3821,
  'about-us' => 3821,
  'about-us-2' => 3821,
  'contact' => 3823,
  'contact-us' => 3823,
  'contact-us-2' => 3823,
  'privacy' => 3825,
  'privacy-policy' => 3825,
  'privacy-policy-2' => 3825,
  'service' => 3819,
  'services' => 3827,
  'service/privacy-policy' => 3825,
  'services/water-leak-detection' => 3829,
  'services/roof-insulation' => 3831,
  'services/waterproofing' => 3833,
  'services/general-maintenance' => 3835,
  'services/building-maintenance' => 3837,
  'services/plumbing' => 3839,
  'services/drain-cleaning' => 3841,
  'services/electrical' => 3843,
  'services/ac-maintenance' => 3845,
  'services/cleaning' => 3847,
  'services/pest-control' => 3849,
  'services/landscaping' => 3851,
  'services/swimming-pools' => 3853,
  'services/painting' => 3855,
  'services/gypsum-board' => 3857,
  'services/interior-design' => 3859,
  'service/kuwait-city' => 3861,
  'service/hawalli' => 3863,
  'service/farwaniya' => 3865,
  'service/ahmadi' => 3867,
  'service/jahra' => 3869,
  'service/mubarak-al-kabeer' => 3871,
 );
}

add_action('parse_request', 'rukn_kw_parse_en', 1);
function rukn_kw_parse_en($wp)
{
 if (is_admin()) {
  return;
 }
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 if (!preg_match('#/kw/en(/|$)#', $path)) {
  return;
 }
 $rel = trim((string) preg_replace('#^.*?/kw/en/?#', '', $path), '/');
 $map = rukn_kw_en_map();
 if (isset($map[$rel])) {
  $wp->query_vars = array('page_id' => (int) $map[$rel]);
 }
}

add_action('wp_footer', 'rukn_kw_en_services_dir', 30);
function rukn_kw_en_services_dir()
{
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 if (!preg_match('#/kw/en/services/?$#', $path)) {
  return;
 }
 $post = get_post(3827);
 if (!$post || $post->post_status !== 'publish') {
  return;
 }
 echo '<div id="rukn-en-dir" class="rukn-wrap" style="max-width:980px;margin:28px auto;padding:18px;background:#fff;color:#0A1A33;border-radius:16px">';
 echo apply_filters('the_content', $post->post_content);
 echo '</div>';
}

add_action('template_redirect', 'rukn_kw_redirect_districts', 0);
function rukn_kw_redirect_districts()
{
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 if (preg_match('#/kw/city/salmiya/?$#', $path)) {
  wp_safe_redirect(home_url('/city/hawalli/'), 301);
  exit;
 }
 if (preg_match('#/kw/city/fintas/?$#', $path)) {
  wp_safe_redirect(home_url('/city/al-ahmadi/'), 301);
  exit;
 }
}

add_action('template_redirect', 'rukn_kw_redirect_english', 0);
function rukn_kw_redirect_english()
{
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 if (!preg_match('#/kw/english(/|$)#', $path)) {
  return;
 }
 $rest = trim((string) preg_replace('#^.*?/kw/english/?#', '', $path), '/');
 $map = array(
  'about-us-2' => 'about',
  'about-us' => 'about',
  'contact-us-2' => 'contact',
  'contact-us' => 'contact',
  'privacy-policy-2' => 'privacy',
  'privacy-policy' => 'privacy',
 );
 if (isset($map[$rest])) {
  $rest = $map[$rest];
 }
 $target = home_url('/en/' . ($rest !== '' ? $rest . '/' : ''));
 wp_safe_redirect($target, 301);
 exit;
}

add_filter('wp_get_nav_menu_items', 'rukn_kw_fix_en_menu', 99, 3);
function rukn_kw_fix_en_menu($items, $menu, $args)
{
 if (!is_array($items)) {
  return $items;
 }
 foreach ($items as $item) {
  if (isset($item->title) && $item->title === 'English') {
   $item->url = home_url('/en/');
  }
  if (isset($item->url) && is_string($item->url)) {
   $item->url = str_replace('/kw/english/', '/kw/en/', $item->url);
   $item->url = str_replace('/en/about-us-2/', '/en/about/', $item->url);
   $item->url = str_replace('/en/contact-us-2/', '/en/contact/', $item->url);
  }
 }
 return $items;
}

add_action('template_redirect', 'rukn_kw_buffer_glue', 1);
function rukn_kw_buffer_glue()
{
 if (is_admin()) {
  return;
 }
 ob_start('rukn_kw_buffer_glue_cb');
}
function rukn_kw_buffer_glue_cb($html)
{
 if (!is_string($html)) {
  return $html;
 }
 $html = str_replace('m@rukn-eltatawer.comالتغطية', 'm@rukn-eltatawer.com التغطية', $html);
 $html = str_replace('الكويتالبريد', 'الكويت البريد', $html);
 $html = str_replace('/kw/english/', '/kw/en/', $html);
 $html = str_replace('"currency":"AED"', '"currency":"KWD"', $html);
 $html = str_replace("'currency':'AED'", "'currency':'KWD'", $html);
 $html = str_replace('data-currency="AED"', 'data-currency="KWD"', $html);
 $html = str_replace('<small>AED</small>', '<small>KWD</small>', $html);
 $html = str_replace('"taxRate":"5"', '"taxRate":"0"', $html);
 $html = str_replace('"taxRate":5', '"taxRate":0', $html);
 $html = preg_replace('~href="tel:\+971[^"]*"~', 'href="https://wa.me/971586634710"', $html);
 $html = preg_replace('~"telephone"\s*:\s*"\+971[^"]*"~', '"telephone":""', $html);
 $html = str_replace('class="uae-svg"', 'class="kw-svg"', $html);
 $html = str_replace("class='uae-svg'", "class='kw-svg'", $html);
 $html = str_replace('.uae-svg', '.kw-svg', $html);
 $html = str_replace(
  '<svg class="kw-svg" viewBox="0 0 300 220" aria-hidden="true"><path d="M40,70 L90,40 L150,30 L210,45 L260,55 L270,90 L250,130 L235,175 L180,195 L120,185 L70,160 L45,120 Z"/></svg>',
  '<svg class="kw-svg" viewBox="0 0 300 220" aria-hidden="true"><path d="M52 78 L162 44 L196 50 L208 78 L172 94 C164 108 166 122 186 132 L230 152 L214 196 L160 208 L88 190 L48 150 L42 110 Z"/></svg>',
  $html
 );
 $html = str_replace('<b data-count="16">0</b><small>خدمة</small>', '<b data-count="236">0</b><small>خدمة</small>', $html);
 $html = str_replace('<b data-count="8">0</b><small>مدن تغطية</small>', '<b data-count="6">0</b><small>محافظات</small>', $html);
 $html = str_replace('<div class="num" data-count="16">0</div><div class="lbl">خدمة</div>', '<div class="num" data-count="236">0</div><div class="lbl">خدمة</div>', $html);
 $html = str_replace('<div class="num" data-count="1248">0</div><div class="lbl">دليل خدمات</div>', '<div class="num" data-count="1416">0</div><div class="lbl">دليل خدمات</div>', $html);
 $html = str_replace('16 خدمة منزلية', '236 خدمة في الدليل', $html);
 $html = str_replace('alt="16 خدمة"', 'alt="236 خدمة"', $html);
 $html = str_replace('>16 خدمة</div>', '>236 خدمة</div>', $html);
 $html = str_replace('8 مدن', '6 محافظات', $html);
 $html = str_replace('تغطية 8 مدينة', 'تغطية 6 محافظات', $html);
 $html = str_replace('> 8 مدينة</span>', '> 6 محافظات</span>', $html);
 $html = str_replace('8 مدينة', '6 محافظات', $html);
 $html = str_replace('16 خدمة', '236 خدمة', $html);
 $html = str_replace('228 خدمة', '236 خدمة', $html);
 $html = str_replace('240 خدمة', '236 خدمة', $html);
 $html = str_replace('data-count="228"', 'data-count="236"', $html);
 $html = str_replace('data-count="240"', 'data-count="236"', $html);
 $html = str_replace('data-count="1368"', 'data-count="1416"', $html);
 $html = str_replace('data-count="1440"', 'data-count="1416"', $html);
 $html = str_replace('نغطي مدينة الكويت، حولي، الفروانية، الأحمدي، الجهراء، مبارك الكبير، السالمية، الفنطاس.', 'نغطي ست محافظات: العاصمة، حولي، الفروانية، الأحمدي، الجهراء، ومبارك الكبير. السالمية ضمن حولي، والفنطاس ضمن الأحمدي.', $html);
 $html = str_replace('نعم، ويختلف حسب نوع الخدمة والخامة المستخدمة — ويُوضَّح لك مكتوباً في عرض السعر قبل البدء.', 'لا نضع ضماناً عاماً لكل الأعمال. أي التزام يُكتب في عرض السعر بعد المعاينة حسب نوع العمل والخامة.', $html);
 $html = str_replace(
  '<p>ركن التطور منصة الخدمات المنزلية المتكاملة الرائدة في تقديم خدمات، كشف تسربات المياه💧🕵️‍♂️عزل الأسطح🏠المسابح🏊‍♂️ التشطيبات🧱الديكورات🎨صيانة عامة🛠️السباكة🚿الكهرباء💡الأجهزة الكهربائية🔌تنسيق الحدائق🌴التنظيف🧼مكافحة الحشرات🐜وكل ما تحتاجه لراحة منزلك أو منشأتك.</p>',
  '<p>ركن التطور يقدم خدمات منزلية داخل محافظات الكويت الست: كشف تسربات، عزل، صيانة، سباكة، كهرباء، تكييف، تنظيف، مكافحة حشرات، حدائق، مسابح وتشطيب. التسعير بالدينار الكويتي بعد المعاينة.</p>',
  $html
 );
 $html = str_replace(
  '<p>Rukn Eltatawer منصة integrated home services الرائدة في تقديم خدمات، Water leak detection💧🕵️‍♂️Roof insulation🏠المسابح🏊‍♂️ التشطيبات🧱الديكورات🎨General maintenance🛠️plumbing🚿الكهرباء💡الأجهزة الكهربائية🔌Landscaping🌴cleaning🧼Pest control🐜and everything you need for a comfortable home or facility.</p>',
  '<p>Rukn El Tatawer provides home services across Kuwait’s six governorates: leak detection, insulation, maintenance, plumbing, electrics, AC, cleaning, pest control, gardens, pools and finishing. Quotes are in Kuwaiti dinar after inspection.</p>',
  $html
 );
 $html = str_replace("t.textContent='Rukn Eltatawer الكويت'", "t.textContent='Rukn El Tatawer Kuwait'", $html);
 $html = str_replace('<a href="https://wa.me/971586634710"></a>', '<a href="https://wa.me/971586634710">WhatsApp</a>', $html);
 $html = str_replace('<option value="السالمية">السالمية</option>', '', $html);
 $html = str_replace('<option value="الفنطاس">الفنطاس</option>', '', $html);
 $html = str_replace('أحجز خدمتك عن طريق واتساب لتحصل على خصم 30%', 'راسل واتساب لمعاينة وعرض سعر مكتوب بالدينار الكويتي', $html);
 $html = str_replace('احصل على معاينة مجانية', 'اطلب معاينة', $html);
 $html = preg_replace(
  '~<div class="acard rv" data-acard-toggle><div class="ah"><img [^>]*alt="(?:السالمية|الفنطاس)"[^>]*>.*?<div class="svcs">.*?</div></div>~s',
  '',
  $html
 );
 $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
 if (preg_match('#/kw/en(/|$)#', $path)) {
  $html = str_replace('جدول المحتويات', 'Contents', $html);
  $html = str_replace('احجز خدمتك الآن ⭐', 'Book your visit', $html);
  $html = str_replace('راسل واتساب لمعاينة وعرض سعر مكتوب بالدينار الكويتي', 'Message WhatsApp for an inspection and a written quote in KWD', $html);
  $html = str_replace('>الواتساب<', '>WhatsApp<', $html);
  $html = str_replace('Rukn Eltatawer الكويت', 'Rukn El Tatawer Kuwait', $html);
  $html = str_replace('الكويت 🇰🇼', 'Kuwait', $html);
 }
 if (function_exists('is_singular') && is_singular('post')) {
  $html = rukn_kw_inject_tax_bar($html);
 }
 $canon = rukn_kw_canonical('');
 $html = preg_replace(
  '~<link[^>]+rel=["\']canonical["\'][^>]*>~i',
  '<link rel="canonical" href="' . esc_url($canon) . '">',
  $html
 );
 return $html;
}

add_action('init', 'rukn_kw_apply_meta_queue', 20);
function rukn_kw_apply_meta_queue()
{
 $raw = get_option('rukn_kw_meta_apply');
 if (empty($raw) || $raw === '0' || $raw === 0) {
  return;
 }
 $json = is_string($raw) ? base64_decode($raw, true) : false;
 if ($json === false && is_string($raw)) {
  $json = $raw;
 }
 $payload = json_decode((string) $json, true);
 if (!is_array($payload) || empty($payload['items'])) {
  update_option('rukn_kw_meta_apply', '0', false);
  return;
 }
 foreach ($payload['items'] as $item) {
  $id = isset($item['id']) ? (int) $item['id'] : 0;
  if ($id < 1) {
   continue;
  }
  if (!empty($item['excerpt'])) {
   wp_update_post(array('ID' => $id, 'post_excerpt' => $item['excerpt']));
  }
  if (!empty($item['rank_math_description'])) {
   update_post_meta($id, 'rank_math_description', $item['rank_math_description']);
  }
  if (!empty($item['rank_math_focus_keyword'])) {
   update_post_meta($id, 'rank_math_focus_keyword', $item['rank_math_focus_keyword']);
  }
  if (!empty($item['meta']) && is_array($item['meta'])) {
   foreach ($item['meta'] as $key => $val) {
    update_post_meta($id, $key, $val);
   }
  }
 }
 update_option('rukn_kw_meta_apply', '0', false);
}

function rukn_kw_city_suffixes()
{
 return array(
  'mubarak-al-kabeer' => 'مبارك الكبير',
  'al-ahmadi' => 'الأحمدي',
  'al-jahra' => 'الجهراء',
  'farwaniya' => 'الفروانية',
  'hawalli' => 'حولي',
  'kuwait' => 'العاصمة',
 );
}

function rukn_kw_tax_bar_html($id)
{
 $chips = '';
 $cities = function_exists('get_the_terms') ? get_the_terms($id, 'cities') : false;
 if (is_array($cities)) {
  foreach ($cities as $t) {
   $url = get_term_link($t);
   if (is_wp_error($url)) {
    continue;
   }
   $chips .= '<a class="rukn-chip rukn-chip-city" href="' . esc_url($url) . '">' . esc_html($t->name) . '</a>';
  }
 }
 $cats = function_exists('get_the_terms') ? get_the_terms($id, 'category') : false;
 if (is_array($cats)) {
  foreach ($cats as $t) {
   $url = get_term_link($t);
   if (is_wp_error($url)) {
    continue;
   }
   $chips .= '<a class="rukn-chip" href="' . esc_url($url) . '">' . esc_html($t->name) . '</a>';
  }
 }
 $sib = '';
 $post = get_post($id);
 $slug = $post ? (string) $post->post_name : '';
 $map = rukn_kw_city_suffixes();
 $svc = '';
 $here = '';
 foreach ($map as $suf => $_name) {
  if ($slug === $suf || substr($slug, -strlen($suf) - 1) === '-' . $suf) {
   $svc = substr($slug, 0, max(0, strlen($slug) - strlen($suf) - 1));
   $here = $suf;
   break;
  }
 }
 if ($svc !== '') {
  foreach ($map as $suf => $name) {
   if ($suf === $here) {
    continue;
   }
   $sib .= '<a class="rukn-chip rukn-chip-sib" href="' . esc_url(home_url('/' . $svc . '-' . $suf . '/')) . '">' . esc_html($name) . '</a>';
  }
 }
 if ($chips === '' && $sib === '') {
  return '';
 }
 $html = '<nav class="rukn-tax" aria-label="التصنيف والمدينة">';
 if ($chips !== '') {
  $html .= '<div class="rukn-tax-row"><span>التصنيف</span>' . $chips . '</div>';
 }
 if ($sib !== '') {
  $html .= '<div class="rukn-tax-row"><span>نفس الخدمة في</span>' . $sib . '</div>';
 }
 $html .= '</nav>';
 return $html;
}

function rukn_kw_inject_tax_bar($html)
{
 $id = function_exists('get_queried_object_id') ? (int) get_queried_object_id() : 0;
 if ($id < 1 || strpos($html, 'class="rukn-tax"') !== false) {
  return $html;
 }
 $bar = rukn_kw_tax_bar_html($id);
 if ($bar === '') {
  return $html;
 }
 $out = preg_replace('~(<div class="rukn-wrap">)~', '$1' . $bar, $html, 1);
 return is_string($out) ? $out : $html;
}

add_action('wp_head', 'rukn_kw_article_css', 40);
function rukn_kw_article_css()
{
 if (!function_exists('is_singular') || !is_singular('post')) {
  return;
 }
 echo '<style id="rukn-kw-article">.rukn-wrap{color:#0A1A33;line-height:1.85;font-size:17px}.rukn-hero{background:linear-gradient(135deg,#0A1F4E 0%,#1269eb 70%,#1FB5A3 140%);color:#fff;border-radius:18px;padding:22px 18px;margin:16px 0 22px}.rukn-hero .hero-label{display:inline-block;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);border-radius:999px;padding:4px 12px;font-size:13px;margin:0 0 10px}.rukn-hero p{color:#f4f7ff;margin:0 0 10px}.rukn-hero-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}.rukn-btn{display:inline-flex;align-items:center;gap:8px;background:#fff;color:#0A1F4E;text-decoration:none;border-radius:12px;padding:11px 16px;font-weight:700;min-height:44px}.rukn-btn-wa{background:#1FB5A3;color:#fff}.rukn-grid{display:grid;grid-template-columns:1fr;gap:12px;margin:14px 0}@media(min-width:720px){.rukn-grid.cols-3{grid-template-columns:1fr 1fr 1fr}.rukn-grid.cols-2{grid-template-columns:1fr 1fr}}.rukn-card,.rukn-step{background:#fff;border:1px solid #d7e3f7;border-radius:16px;padding:16px;box-shadow:0 8px 24px rgba(10,31,78,.06)}.rukn-card>i,.rukn-step .num{color:#1269eb}.rukn-card h3,.rukn-step h3{margin:8px 0 6px;color:#0A1F4E;font-size:18px}.rukn-step{display:flex;gap:12px;align-items:flex-start}.rukn-step .num{min-width:42px;height:42px;border-radius:12px;background:#e8f1ff;display:flex;align-items:center;justify-content:center;font-weight:800}.responsive-table{overflow-x:auto;margin:12px 0 20px;border:1px solid #d7e3f7;border-radius:14px}.responsive-table table{width:100%;border-collapse:collapse;min-width:280px}.responsive-table th{background:#0A1F4E;color:#fff;text-align:right;padding:10px}.responsive-table td{padding:10px;border-top:1px solid #e6eef8}.rukn-cta{background:#0A1F4E;color:#fff;border-radius:18px;padding:20px;margin:22px 0}.rukn-cta h2{color:#fff;margin:8px 0;font-size:22px}.author-box{background:#f4f8ff;border:1px solid #d7e3f7;border-radius:12px;padding:10px 14px;margin:0 0 16px;font-size:14px}.rukn-tax{margin:0 0 16px;padding:12px 14px;background:#f4f8ff;border:1px solid #d7e3f7;border-radius:14px}.rukn-tax-row{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0 0 8px}.rukn-tax-row:last-child{margin:0}.rukn-tax-row>span{color:#0A1F4E;font-weight:700;font-size:13px}.rukn-chip{display:inline-flex;align-items:center;background:#fff;border:1px solid #d7e3f7;color:#0A1F4E;text-decoration:none;border-radius:999px;padding:6px 12px;font-size:13px;min-height:36px}.rukn-chip-city{background:#0A1F4E;color:#fff;border-color:#0A1F4E}.rukn-chip-sib{border-color:#1FB5A3}</style>';
}
