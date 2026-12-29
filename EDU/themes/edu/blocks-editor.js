(function (blocks, element, components, blockEditor, i18n, serverSideRender) {
    'use strict';

    var el = element.createElement;
    var Fragment = element.Fragment;
    var InspectorControls = blockEditor.InspectorControls;
    var PanelBody = components.PanelBody;
    var SelectControl = components.SelectControl;
    var TextControl = components.TextControl;
    var TextareaControl = components.TextareaControl;
    var ServerSideRender = serverSideRender;
    var __ = i18n.__;

    function preview(name, attributes) {
        return el(ServerSideRender, {block: name, attributes: attributes});
    }

    function register(name, title, icon, attributes, panel) {
        blocks.registerBlockType(name, {
            apiVersion: 3,
            title: title,
            icon: icon,
            category: 'theme',
            attributes: attributes,
            supports: {html: false, align: true},
            edit: function (props) {
                return el(
                    Fragment,
                    null,
                    el(InspectorControls, null, el(PanelBody, {title: __('EDU settings'), initialOpen: true}, panel(props))),
                    el('div', {className: 'edu-block-preview'}, preview(name, props.attributes))
                );
            },
            save: function () { return null; }
        });
    }

    register('edu/section-menu', __('EDU section menu'), 'menu', {
        section: {type: 'string', default: 'community'},
        className: {type: 'string', default: 'section-menu'}
    }, function (props) {
        return [
            el(SelectControl, {
                key: 'section',
                label: __('Menu position'),
                value: props.attributes.section,
                options: [
                    {label: 'Main navigation', value: 'main-menu'},
                    {label: 'Top bar', value: 'top-menu'},
                    {label: 'Footer', value: 'footer-menu'},
                    {label: 'About', value: 'about'},
                    {label: 'Apply', value: 'apply'},
                    {label: 'Community', value: 'community'},
                    {label: 'Membership', value: 'membership'},
                    {label: 'Terms', value: 'term'}
                ],
                onChange: function (value) { props.setAttributes({section: value}); }
            }),
            el(SelectControl, {
                key: 'style',
                label: __('Appearance'),
                value: props.attributes.className,
                options: [
                    {label: 'Section navigation', value: 'section-menu'},
                    {label: 'Top bar', value: 'top'},
                    {label: 'Main navigation', value: 'primary'},
                    {label: 'Footer navigation', value: 'bottom'},
                    {label: 'Sitemap navigation', value: 'map'}
                ],
                onChange: function (value) { props.setAttributes({className: value}); }
            })
        ];
    });

    register('edu/contact', __('EDU multilingual contact'), 'location', {
        koreanText: {type: 'string', default: '사단법인 : 성공적인 통일을 만들어가는 사람들 대표 : 남바다 주소 : 서울특별시 마포구 양화로 81 (서교동) 패스트파이브 412호'},
        englishText: {type: 'string', default: 'People for Successful COrean REunification President: Bada Nam Address: Room 412, 4th floor, H Square Building (FASTFIVE), 81 Yanghwa-ro, Mapo-gu, Seoul, Republic of Korea'},
        phone: {type: 'string', default: '02-6497-5035'},
        email: {type: 'string', default: 'pscore@pscore.org'},
        copyright: {type: 'string', default: 'PSCORE Since 2006. Copyright © PSCORE All Rights Reserved.'}
    }, function (props) {
        return [
            el(TextareaControl, {key: 'ko', label: __('Korean text'), value: props.attributes.koreanText, onChange: function (value) { props.setAttributes({koreanText: value}); }}),
            el(TextareaControl, {key: 'en', label: __('English text'), value: props.attributes.englishText, onChange: function (value) { props.setAttributes({englishText: value}); }}),
            el(TextControl, {key: 'phone', label: __('Telephone'), value: props.attributes.phone, onChange: function (value) { props.setAttributes({phone: value}); }}),
            el(TextControl, {key: 'email', label: __('Email'), value: props.attributes.email, onChange: function (value) { props.setAttributes({email: value}); }}),
            el(TextareaControl, {key: 'copyright', label: __('Copyright'), value: props.attributes.copyright, onChange: function (value) { props.setAttributes({copyright: value}); }})
        ];
    });

    register('edu/dialog', __('EDU dialog'), 'welcome-view-site', {
        type: {type: 'string', default: 'sitemap'},
        koreanTitle: {type: 'string', default: '사이트맵'},
        englishTitle: {type: 'string', default: 'Sitemap'}
    }, function (props) {
        return [
            el(SelectControl, {
                key: 'type',
                label: __('Dialog'),
                value: props.attributes.type,
                options: [
                    {label: 'Sitemap', value: 'sitemap'},
                    {label: 'Login', value: 'login'}
                ],
                onChange: function (value) {
                    props.setAttributes({
                        type: value,
                        koreanTitle: value === 'login' ? '로그인' : '사이트맵',
                        englishTitle: value === 'login' ? 'Login' : 'Sitemap'
                    });
                }
            }),
            el(TextControl, {key: 'ko', label: __('Korean title'), value: props.attributes.koreanTitle, onChange: function (value) { props.setAttributes({koreanTitle: value}); }}),
            el(TextControl, {key: 'en', label: __('English title'), value: props.attributes.englishTitle, onChange: function (value) { props.setAttributes({englishTitle: value}); }})
        ];
    });

})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.i18n, window.wp.serverSideRender);
