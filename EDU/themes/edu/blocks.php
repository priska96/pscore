<?php

function edu_dialog_links($menu){
    $menu=preg_replace('/href="#"/','href="#edu-map"',$menu,1);
    if(is_user_logged_in())return $menu;
    $login=get_permalink(edu_en()?4649:374);
    if(!$login)return $menu;
    $links=new WP_HTML_Tag_Processor($menu);
    while($links->next_tag('a')){
        $href=$links->get_attribute('href');
        if(is_string($href) && untrailingslashit($href)===untrailingslashit($login)){
            $links->set_attribute('href','#edu-login');
        }
    }
    return $links->get_updated_html();
}

function edu_render_section_menu($attributes,$class=''){
    $slug=sanitize_key($attributes['section'] ?? '');
    if(!$slug)return '';
    $class=trim($class.' '.sanitize_html_class($attributes['className'] ?? ''));
    if(!$class)$class='section-menu';
    if($slug==='membership')$slug=is_user_logged_in()?'membership-logged-in':'membership-logged-out';
    $menu=edu_menu($slug,$class);
    if($class==='top' || str_contains(' '.$class.' ',' top ')){
        $menu=edu_dialog_links($menu);
    }
    if(str_contains(' '.$class.' ',' primary ')){
        $menu='<button class="hamburger" aria-label="Menu" aria-expanded="false">☰</button>'.$menu;
    }
    return $menu;
}

function edu_render_contact($attributes){
    $en=edu_en();
    $text=$en
        ? ($attributes['englishText'] ?? edu_footer_contact())
        : ($attributes['koreanText'] ?? edu_footer_contact());
    $phone=$attributes['phone'] ?? get_theme_mod('edu_footer_phone','02-6497-5035');
    $email=$attributes['email'] ?? get_theme_mod('edu_footer_email','pscore@pscore.org');
    $copyright=$attributes['copyright'] ?? get_theme_mod('edu_footer_copyright','PSCORE Since 2006. Copyright © PSCORE All Rights Reserved.');
    return '<div class="edu-contact-text">'.nl2br(esc_html($text)).'<br>'.($en?'Tel':'전화').' : '.esc_html($phone).' · '.esc_html($email).'<br><br>'.esc_html($copyright).'</div>';
}

function edu_register_blocks(){
    register_block_type('edu/section-menu',[
        'api_version'=>3,
        'attributes'=>[
            'section'=>['type'=>'string','default'=>'community'],
            'className'=>['type'=>'string','default'=>'section-menu'],
        ],
        'render_callback'=>function($attributes){
            return edu_render_section_menu($attributes);
        },
    ]);

    register_block_type('edu/contact',[
        'api_version'=>3,
        'attributes'=>[
            'koreanText'=>['type'=>'string','default'=>'사단법인 : 성공적인 통일을 만들어가는 사람들 대표 : 남바다 주소 : 서울특별시 마포구 양화로 81 (서교동) 패스트파이브 412호'],
            'englishText'=>['type'=>'string','default'=>'People for Successful COrean REunification President: Bada Nam Address: Room 412, 4th floor, H Square Building (FASTFIVE), 81 Yanghwa-ro, Mapo-gu, Seoul, Republic of Korea'],
            'phone'=>['type'=>'string','default'=>'02-6497-5035'],
            'email'=>['type'=>'string','default'=>'pscore@pscore.org'],
            'copyright'=>['type'=>'string','default'=>'PSCORE Since 2006. Copyright © PSCORE All Rights Reserved.'],
        ],
        'render_callback'=>'edu_render_contact',
    ]);

    register_block_type('edu/dialog',[
        'api_version'=>3,
        'attributes'=>[
            'type'=>['type'=>'string','default'=>'sitemap'],
            'koreanTitle'=>['type'=>'string','default'=>'사이트맵'],
            'englishTitle'=>['type'=>'string','default'=>'Sitemap'],
        ],
        'render_callback'=>function($attributes){
            $en=edu_en();
            $type=in_array($attributes['type'] ?? '',['sitemap','login'],true)?$attributes['type']:'sitemap';
            $id='edu-'.($type==='login'?'login':'map');
            $title=$en?($attributes['englishTitle'] ?? 'Sitemap'):($attributes['koreanTitle'] ?? '사이트맵');
            if($type==='login' && is_user_logged_in())return '';
            $body=$type==='login'
                ? do_shortcode('[cosmosfarm_members_login_form]')
                : edu_menu('main-menu','map');
            $close=esc_attr($en?'Close':'닫기');
            return '<dialog id="'.esc_attr($id).'" class="edu-dialog" aria-labelledby="'.esc_attr($id.'-title').'"><div class="edu-dialog-header"><h2 id="'.esc_attr($id.'-title').'">'.esc_html($title).'</h2><form method="dialog"><button aria-label="'.$close.'">×</button></form></div><div class="edu-dialog-body">'.$body.'</div></dialog>';
        },
    ]);

}
add_action('init','edu_register_blocks');
