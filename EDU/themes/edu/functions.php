<?php
require __DIR__.'/account.php';
require __DIR__.'/blocks.php';
function edu_en(){return function_exists('pll_current_language') ? pll_current_language()==='en' : str_starts_with(get_locale(),'en');}
function edu_menu($slug,$class,$depth=0){
    $location='edu-'.$slug;
    $args=[
        'container'=>'nav',
        'container_class'=>$class,
        'echo'=>false,
        'fallback_cb'=>false,
        'depth'=>$depth,
    ];
    if(has_nav_menu($location)){
        $args['theme_location']=$location;
    }else{
        $args['menu']=$slug.(edu_en()?'-en':'');
    }
    return wp_nav_menu($args);
}
function edu_footer_contact(){
    $en=edu_en();
    $default=$en
        ? 'People for Successful COrean REunification President: Bada Nam Address: Room 412, 4th floor, H Square Building (FASTFIVE), 81 Yanghwa-ro, Mapo-gu, Seoul, Republic of Korea'
        : '사단법인 : 성공적인 통일을 만들어가는 사람들 대표 : 남바다 주소 : 서울특별시 마포구 양화로 81 (서교동) 패스트파이브 412호';
    return get_theme_mod($en?'edu_contact_en':'edu_contact_ko',$default);
}
function edu_footer_customizer($customizer){
    $customizer->add_section('edu_footer',[
        'title'=>'EDU Footer',
        'description'=>'Edit the footer contact details. Use the language selector in the preview to check both versions.',
        'priority'=>35,
    ]);
    $settings=[
        'edu_contact_ko'=>[
            'label'=>'Contact text (Korean)',
            'default'=>'사단법인 : 성공적인 통일을 만들어가는 사람들 대표 : 남바다 주소 : 서울특별시 마포구 양화로 81 (서교동) 패스트파이브 412호',
            'type'=>'textarea',
        ],
        'edu_contact_en'=>[
            'label'=>'Contact text (English)',
            'default'=>'People for Successful COrean REunification President: Bada Nam Address: Room 412, 4th floor, H Square Building (FASTFIVE), 81 Yanghwa-ro, Mapo-gu, Seoul, Republic of Korea',
            'type'=>'textarea',
        ],
        'edu_footer_phone'=>[
            'label'=>'Telephone number',
            'default'=>'02-6497-5035',
            'type'=>'text',
        ],
        'edu_footer_email'=>[
            'label'=>'Email address',
            'default'=>'pscore@pscore.org',
            'type'=>'text',
        ],
        'edu_footer_copyright'=>[
            'label'=>'Copyright text',
            'default'=>'PSCORE Since 2006. Copyright © PSCORE All Rights Reserved.',
            'type'=>'text',
        ],
    ];
    foreach($settings as $id=>$setting){
        $customizer->add_setting($id,[
            'default'=>$setting['default'],
            'sanitize_callback'=>$id==='edu_footer_email'?'sanitize_email':'sanitize_textarea_field',
            'transport'=>'refresh',
        ]);
        $customizer->add_control($id,[
            'label'=>$setting['label'],
            'section'=>'edu_footer',
            'type'=>$setting['type'],
        ]);
    }
    $customizer->add_setting('edu_footer_logo',[
        'default'=>'',
        'sanitize_callback'=>'absint',
        'transport'=>'refresh',
    ]);
    $customizer->add_control(new WP_Customize_Media_Control($customizer,'edu_footer_logo',[
        'label'=>'Footer logo',
        'section'=>'edu_footer',
        'mime_type'=>'image',
    ]));
}
add_action('customize_register','edu_footer_customizer');
add_action('admin_enqueue_scripts',function($hook){
    if($hook!=='nav-menus.php')return;
    wp_add_inline_script('jquery-core',<<<'JS'
jQuery(function($){
    $('select[name="menu-locations[cosmosfarm-members-header-menu]"]').closest('tr').hide();
});
JS
    );
});
add_action('after_setup_theme',function(){
    add_editor_style(['layout.css','design.css']);
    register_nav_menus([
        'edu-top-menu'=>'Top bar',
        'edu-main-menu'=>'Main navigation and sitemap',
        'edu-footer-menu'=>'Footer',
        'edu-about'=>'About section',
        'edu-apply'=>'Apply section',
        'edu-community'=>'Community section',
        'edu-membership-logged-out'=>'Membership section, logged out',
        'edu-membership-logged-in'=>'Membership section, logged in',
        'edu-term'=>'Terms section',
    ]);
});
add_action('wp_enqueue_scripts',function(){
    foreach(['forms','layout','member','design','directory'] as $file) wp_enqueue_style('edu-'.$file,get_stylesheet_directory_uri()."/$file.css",[],filemtime(__DIR__."/$file.css"));
    wp_enqueue_script('edu-ui',get_stylesheet_directory_uri().'/site.js',[],filemtime(__DIR__.'/site.js'),true);
    $search_pages=edu_en()?[4655,4659]:[9,129];
    wp_add_inline_script('edu-ui','window.eduSearchPages = '.wp_json_encode(array_map('get_permalink',$search_pages)).';','before');
},99);
add_action('enqueue_block_editor_assets',function(){
    wp_enqueue_style(
        'edu-block-editor',
        get_stylesheet_directory_uri().'/blocks-editor.css',
        [],
        filemtime(__DIR__.'/blocks-editor.css')
    );
    wp_enqueue_script(
        'edu-blocks-editor',
        get_stylesheet_directory_uri().'/blocks-editor.js',
        ['wp-blocks','wp-block-editor','wp-components','wp-element','wp-i18n','wp-server-side-render'],
        filemtime(__DIR__.'/blocks-editor.js'),
        true
    );
});
add_shortcode('edu_nav',function($atts){
    return edu_render_section_menu([
        'section'=>$atts['section']??'',
        'className'=>'section-menu',
    ]);
});
add_shortcode('edu_header',function(){
    if(is_page([374,4649]))return '';
    $top=edu_dialog_links(edu_menu('top-menu','top'));
    return '<div class="edu-header">'.$top.'<div class="bar"><a href="'.(edu_en()?'/en/':'/').'"><img width="250" src="/wp-content/uploads/2020/05/logo-1.png" alt="PSCORE EDU"></a><button class="hamburger" aria-label="Menu" aria-expanded="false">☰</button>'.edu_menu('main-menu','primary').'</div></div>';
});
add_shortcode('edu_footer',function(){
    if(is_page([374,4649]))return '';
    $en=edu_en();
    $contact=edu_footer_contact();
    $phone=get_theme_mod('edu_footer_phone','02-6497-5035');
    $email=get_theme_mod('edu_footer_email','pscore@pscore.org');
    $copyright=get_theme_mod('edu_footer_copyright','PSCORE Since 2006. Copyright © PSCORE All Rights Reserved.');
    $logo_id=absint(get_theme_mod('edu_footer_logo'));
    $logo=$logo_id?wp_get_attachment_image($logo_id,'medium',false,['alt'=>'PSCORE']):'<img src="/wp-content/uploads/2020/01/logo-footer.png" alt="PSCORE">';
    $close=esc_html($en?'Close':'닫기');
    $login=is_user_logged_in()?'':'<dialog id="edu-login" class="edu-dialog" aria-labelledby="edu-login-title"><div class="edu-dialog-header"><h2 id="edu-login-title">'.($en?'Login':'로그인').'</h2><form method="dialog"><button aria-label="'.$close.'">×</button></form></div><div class="edu-dialog-body">'.do_shortcode('[cosmosfarm_members_login_form]').'</div></dialog>';
    return '<footer class="edu-footer">'.edu_menu('footer-menu','bottom').'<div class="contact">'.$logo.'<div>'.nl2br(esc_html($contact)).'<br>'.($en?'Tel':'전화').' : '.esc_html($phone).' · '.esc_html($email).'<br><br>'.esc_html($copyright).'</div></div></footer><dialog id="edu-map" class="edu-dialog" aria-labelledby="edu-map-title"><div class="edu-dialog-header"><h2 id="edu-map-title">'.($en?'Sitemap':'사이트맵').'</h2><form method="dialog"><button aria-label="'.$close.'">×</button></form></div><div class="edu-dialog-body">'.edu_menu('main-menu','map').'</div></dialog>'.$login;
});
