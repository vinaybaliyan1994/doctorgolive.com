<!DOCTYPE html>
<html>

<head>
    <title>GrapesJS Builder</title>
    <link href="https://unpkg.com/grapesjs/dist/css/grapes.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/lib/grapesjs-plugin-filestack.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/lib/grapesjs-rte-extensions.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/lib/grapick.min.css') }}">
    <link href="https://unpkg.com/grapesjs-component-code-editor/dist/grapesjs-component-code-editor.min.css"
        rel="stylesheet">
    <link href="https://unpkg.com/grapesjs-indexeddb-ui/dist/grapesjs-indexeddb-ui.min.css" rel="stylesheet">

    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        #gjs {
            height: 100vh;
        }
    </style>
</head>

<body>
    <div id="gjs">
        <h1>Drag components here</h1>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://malsup.github.io/jquery.blockUI.js"></script>
    <script src="https://unpkg.com/grapesjs"></script>
    <script src="https://unpkg.com/grapesjs-blocks-basic@1.0.1"></script>
    <script src="https://unpkg.com/grapesjs-plugin-forms@2.0.5"></script>
    <script src="https://unpkg.com/grapesjs-component-countdown@1.0.1"></script>
    <script src="https://unpkg.com/grapesjs-plugin-export@1.0.11"></script>
    <script src="https://unpkg.com/grapesjs-tabs@1.0.6"></script>
    <script src="https://unpkg.com/grapesjs-custom-code@1.0.1"></script>
    <script src="https://unpkg.com/grapesjs-touch@0.1.1"></script>
    <script src="https://unpkg.com/grapesjs-parser-postcss@1.0.1"></script>
    <script src="https://unpkg.com/grapesjs-tooltip@0.1.7"></script>
    <script src="https://unpkg.com/grapesjs-tui-image-editor@0.1.3"></script>
    <script src="https://unpkg.com/grapesjs-typed@1.0.5"></script>
    <script src="https://unpkg.com/grapesjs-style-bg@2.0.1"></script>
    <script src="https://unpkg.com/grapesjs-preset-webpage@1.0.2"></script>
    <script src="https://andcmatias.github.io/grapesjs-code-editor/dist/grapesjs-code-editor.min.js"></script>
    <script src="https://unpkg.com/grapesjs-component-code-editor"></script>
    <script src="https://unpkg.com/grapesjs-indexeddb-ui"></script>
    <script src="https://unpkg.com/grapesjs-navbar"></script>
    <script src="{{ asset('admin/assets/js/lib/toastr.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/lib/grapesjs-touch.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/lib/grapesjs-rte-extensions.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        // Utility object for DOM manipulation and UI blocking
        var blocksPage = {
            get: function(query) {
                var el;
                if (query === document) return document;
                if (query && query.nodeType === 1) return query;
                if (el = document.getElementById(query)) return el;
                if (el = document.getElementsByTagName(query)) return el[0];
                if (el = document.getElementsByClassName(query)) return el[0];
                return null;
            },
            addClass: function(el, className) {
                if (!el || typeof className === 'undefined') return;
                var classNames = className.split(' ');
                if (el.classList) {
                    for (var i = 0; i < classNames.length; i++) {
                        if (classNames[i] && classNames[i].length > 0) {
                            el.classList.add(blocksPage.trim(classNames[i]));
                        }
                    }
                } else if (!blocksPage.hasClass(el, className)) {
                    for (var i = 0; i < classNames.length; i++) {
                        el.className += ' ' + blocksPage.trim(classNames[i]);
                    }
                }
            },
            actualWidth: function(el, cache) {
                return blocksPage.actualCss(el, 'width', cache);
            },
            actualCss: function(el, prop, cache) {
                if (el instanceof HTMLElement === false) return;
                if (!el.getAttribute('m-hidden-' + prop) || cache === false) {
                    var value;
                    el.style.cssText = 'position: absolute; visibility: hidden; display: block;';
                    if (prop == 'width') value = el.offsetWidth;
                    else if (prop == 'height') value = el.offsetHeight;
                    el.style.cssText = '';
                    el.setAttribute('m-hidden-' + prop, value);
                    return parseFloat(value);
                }
                return parseFloat(el.getAttribute('m-hidden-' + prop));
            },
            remove: function(el) {
                if (el && el.parentNode) el.parentNode.removeChild(el);
            },
            trim: function(string) {
                return string.trim();
            },
            hasClass: function(el, className) {
                if (!el) return;
                return el.classList ? el.classList.contains(className) : new RegExp('\\b' + className + '\\b').test(
                    el.className);
            },
            css: function(el, styleProp, value) {
                el = blocksPage.get(el);
                if (!el) return;
                if (value !== undefined) {
                    el.style[styleProp] = value;
                } else {
                    var value, defaultView = (el.ownerDocument || document).defaultView;
                    if (defaultView && defaultView.getComputedStyle) {
                        styleProp = styleProp.replace(/([A-Z])/g, "-$1").toLowerCase();
                        return defaultView.getComputedStyle(el, null).getPropertyValue(styleProp);
                    } else if (el.currentStyle) {
                        styleProp = styleProp.replace(/\-(\w)/g, function(str, letter) {
                            return letter.toUpperCase();
                        });
                        value = el.currentStyle[styleProp];
                        if (/^\d+(em|pt|%|ex)?$/i.test(value)) {
                            return (function(value) {
                                var oldLeft = el.style.left,
                                    oldRsLeft = el.runtimeStyle.left;
                                el.runtimeStyle.left = el.currentStyle.left;
                                el.style.left = value || 0;
                                value = el.style.pixelLeft + "px";
                                el.style.left = oldLeft;
                                el.runtimeStyle.left = oldRsLeft;
                                return value;
                            })(value);
                        }
                        return value;
                    }
                }
            },
            block: function(target, options) {
                var el = $(target);
                options = $.extend(true, {
                    opacity: 0.03,
                    overlayColor: '#000000',
                    state: 'brand',
                    type: 'loader',
                    size: 'lg',
                    centerX: true,
                    centerY: true,
                    message: '',
                    shadow: true,
                    width: 'auto'
                }, options);
                var skin, state, loading, size, html;
                if (options.type == 'spinner') {
                    skin = options.skin ? 'm-spinner--skin-' + options.skin : '';
                    state = options.state ? 'm-spinner--' + options.state : '';
                    loading = '<div class="m-spinner ' + skin + ' ' + state + '"></div>';
                } else {
                    skin = options.skin ? 'm-loader--skin-' + options.skin : '';
                    state = options.state ? 'm-loader--' + options.state : '';
                    size = options.size ? 'm-loader--' + options.size : '';
                    loading = '<div class="m-loader ' + skin + ' ' + state + ' ' + size + '"></div>';
                }
                if (options.message && options.message.length > 0) {
                    var classes = 'm-blockui ' + (options.shadow === false ? 'm-blockui-no-shadow' : '');
                    html = '<div class="' + classes + '"><span>' + options.message + '</span><span>' + loading +
                        '</span></div>';
                    var el = document.createElement('div');
                    blocksPage.get('body').prepend(el);
                    blocksPage.addClass(el, classes);
                    el.innerHTML = '<span>' + options.message + '</span><span>' + loading + '</span>';
                    options.width = blocksPage.actualWidth(el) + 10;
                    blocksPage.remove(el);
                    if (target == 'body') {
                        html = '<div class="' + classes + '" style="margin-left:-' + (options.width / 2) +
                            'px;"><span>' + options.message + '</span><span>' + loading + '</span></div>';
                    }
                } else {
                    html = loading;
                }
                var params = {
                    message: html,
                    centerY: options.centerY,
                    centerX: options.centerX,
                    css: {
                        top: '30%',
                        left: '50%',
                        border: '0',
                        padding: '0',
                        backgroundColor: 'none',
                        width: options.width
                    },
                    overlayCSS: {
                        backgroundColor: options.overlayColor,
                        opacity: options.opacity,
                        cursor: 'wait',
                        zIndex: '10'
                    },
                    onUnblock: function() {
                        if (el && el[0]) {
                            blocksPage.css(el[0], 'position', '');
                            blocksPage.css(el[0], 'zoom', '');
                        }
                    }
                };
                if (target == 'body') {
                    params.css.top = '50%';
                    $.blockUI(params);
                } else {
                    var el = $(target);
                    el.block(params);
                }
            },
            unblock: function(target) {
                if (target && target != 'body') {
                    $(target).unblock();
                } else {
                    $.unblockUI();
                }
            },
            blockPage: function(options) {
                return blocksPage.block('body', options);
            },
            unblockPage: function() {
                return blocksPage.unblock('body');
            }
        };

        // Simplified block/unblock wrapper
        var block = {
            block: (el) => {
                el = el || '';
                const blockConf = {
                    opacity: 0.5,
                    overlayColor: '#000000',
                    type: 'loader',
                    state: 'info',
                    message: 'Aguarde...'
                };
                if (el == '') {
                    blocksPage.blockPage(blockConf);
                } else if (typeof el === 'object') {
                    blocksPage.block(el, blockConf);
                } else {
                    if (String(el).substr(0, 1) != "#") {
                        el = "#" + el;
                    }
                    blocksPage.block(el, blockConf);
                }
            },
            unblock: (el) => {
                el = el || '';
                if (el == '') {
                    blocksPage.unblockPage();
                } else if (typeof el === 'object') {
                    blocksPage.unblock(el);
                } else {
                    if (String(el).substr(0, 1) != "#") {
                        el = "#" + el;
                    }
                    blocksPage.unblock(el);
                }
            }
        };

        // Initialize GrapesJS editor
        const editor = grapesjs.init({
            container: '#gjs',
            fromElement: true,
            height: '100%',
            showOffsets: true,
            assetManager: {
                embedAsBase64: false,
                upload: '/api/upload-image',
                autoAdd: 1,
                uploadFile: function(e) {
                    const files = e.dataTransfer ? e.dataTransfer.files : e.target.files;
                    const formData = new FormData();
                    for (let i = 0; i < files.length; i++) {
                        formData.append('images[]', files[i]);
                    }
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ||
                        '{{ csrf_token() }}';
                    formData.append('_token', csrfToken);

                    return fetch('/api/upload-image', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.error) {
                                throw new Error(data.error);
                            }
                            console.log('Upload response:', data); // Debug
                            const assetManager = editor.AssetManager;
                            data.forEach(asset => {
                                assetManager.add({
                                    src: asset.src,
                                    type: 'image',
                                    name: asset.name || asset.src.split('/').pop(),
                                });
                            });
                            return data;
                        })
                        .catch(error => {
                            console.error('Upload failed:', error);
                            toastr.error('Failed to upload image: ' + error.message);
                            throw error; // Ensure error propagates
                        });
                },
            },
            selectorManager: {
                componentFirst: true
            },
            storageManager: {
                autoload: false
            },
            styleManager: {
                sectors: [{
                    name: 'General',
                    properties: [{
                            extend: 'float',
                            type: 'radio',
                            default: 'none',
                            options: [{
                                    value: 'none',
                                    className: 'fa fa-times'
                                },
                                {
                                    value: 'left',
                                    className: 'fa fa-align-left'
                                },
                                {
                                    value: 'right',
                                    className: 'fa fa-align-right'
                                }
                            ],
                        },
                        'display',
                        {
                            extend: 'position',
                            type: 'select'
                        },
                        'top',
                        'right',
                        'left',
                        'bottom',
                    ],
                }, {
                    name: 'Dimension',
                    open: false,
                    properties: [
                        'width',
                        {
                            id: 'flex-width',
                            type: 'integer',
                            name: 'Width',
                            units: ['px', '%'],
                            property: 'flex-basis',
                            toRequire: 1,
                        },
                        'height',
                        'max-width',
                        'min-height',
                        'margin',
                        'padding'
                    ],
                }, {
                    name: 'Typography',
                    open: false,
                    properties: [
                        'font-family',
                        'font-size',
                        'font-weight',
                        'letter-spacing',
                        'color',
                        'line-height',
                        {
                            extend: 'text-align',
                            options: [{
                                    id: 'left',
                                    label: 'Left',
                                    className: 'fa fa-align-left'
                                },
                                {
                                    id: 'center',
                                    label: 'Center',
                                    className: 'fa fa-align-center'
                                },
                                {
                                    id: 'right',
                                    label: 'Right',
                                    className: 'fa fa-align-right'
                                },
                                {
                                    id: 'justify',
                                    label: 'Justify',
                                    className: 'fa fa-align-justify'
                                }
                            ],
                        },
                        {
                            property: 'text-decoration',
                            type: 'radio',
                            default: 'none',
                            options: [{
                                    id: 'none',
                                    label: 'None',
                                    className: 'fa fa-times'
                                },
                                {
                                    id: 'underline',
                                    label: 'underline',
                                    className: 'fa fa-underline'
                                },
                                {
                                    id: 'line-through',
                                    label: 'Line-through',
                                    className: 'fa fa-strikethrough'
                                }
                            ],
                        },
                        'text-shadow'
                    ],
                }, {
                    name: 'Decorations',
                    open: false,
                    properties: [
                        'opacity',
                        'border-radius',
                        'border',
                        'box-shadow',
                        'background',
                    ],
                }, {
                    name: 'Extra',
                    open: false,
                    buildProps: [
                        'transition',
                        'perspective',
                        'transform'
                    ],
                }, {
                    name: 'Flex',
                    open: false,
                    properties: [{
                        name: 'Flex Container',
                        property: 'display',
                        type: 'select',
                        defaults: 'block',
                        list: [{
                                value: 'block',
                                name: 'Disable'
                            },
                            {
                                value: 'flex',
                                name: 'Enable'
                            }
                        ],
                    }, {
                        name: 'Flex Parent',
                        property: 'label-parent-flex',
                        type: 'integer',
                    }, {
                        name: 'Direction',
                        property: 'flex-direction',
                        type: 'radio',
                        defaults: 'row',
                        list: [{
                            value: 'row',
                            name: 'Row',
                            className: 'icons-flex icon-dir-row',
                            title: 'Row',
                        }, {
                            value: 'row-reverse',
                            name: 'Row reverse',
                            className: 'icons-flex icon-dir-row-rev',
                            title: 'Row reverse',
                        }, {
                            value: 'column',
                            name: 'Column',
                            title: 'Column',
                            className: 'icons-flex icon-dir-col',
                        }, {
                            value: 'column-reverse',
                            name: 'Column reverse',
                            title: 'Column reverse',
                            className: 'icons-flex icon-dir-col-rev',
                        }],
                    }, {
                        name: 'Justify',
                        property: 'justify-content',
                        type: 'radio',
                        defaults: 'flex-start',
                        list: [{
                            value: 'flex-start',
                            className: 'icons-flex icon-just-start',
                            title: 'Start',
                        }, {
                            value: 'flex-end',
                            title: 'End',
                            className: 'icons-flex icon-just-end',
                        }, {
                            value: 'space-between',
                            title: 'Space between',
                            className: 'icons-flex icon-just-sp-bet',
                        }, {
                            value: 'space-around',
                            title: 'Space around',
                            className: 'icons-flex icon-just-sp-ar',
                        }, {
                            value: 'center',
                            title: 'Center',
                            className: 'icons-flex icon-just-sp-cent',
                        }],
                    }, {
                        name: 'Align',
                        property: 'align-items',
                        type: 'radio',
                        defaults: 'center',
                        list: [{
                            value: 'flex-start',
                            title: 'Start',
                            className: 'icons-flex icon-al-start',
                        }, {
                            value: 'flex-end',
                            title: 'End',
                            className: 'icons-flex icon-al-end',
                        }, {
                            value: 'stretch',
                            title: 'Stretch',
                            className: 'icons-flex icon-al-str',
                        }, {
                            value: 'center',
                            title: 'Center',
                            className: 'icons-flex icon-al-center',
                        }],
                    }, {
                        name: 'Flex Children',
                        property: 'label-parent-flex',
                        type: 'integer',
                    }, {
                        name: 'Order',
                        property: 'order',
                        type: 'integer',
                        defaults: 0,
                        min: 0
                    }, {
                        name: 'Flex',
                        property: 'flex',
                        type: 'composite',
                        properties: [{
                            name: 'Grow',
                            property: 'flex-grow',
                            type: 'integer',
                            defaults: 0,
                            min: 0
                        }, {
                            name: 'Shrink',
                            property: 'flex-shrink',
                            type: 'integer',
                            defaults: 0,
                            min: 0
                        }, {
                            name: 'Basis',
                            property: 'flex-basis',
                            type: 'integer',
                            units: ['px', '%', ''],
                            unit: '',
                            defaults: 'auto',
                        }],
                    }, {
                        name: 'Align',
                        property: 'align-self',
                        type: 'radio',
                        defaults: 'auto',
                        list: [{
                            value: 'auto',
                            name: 'Auto',
                        }, {
                            value: 'flex-start',
                            title: 'Start',
                            className: 'icons-flex icon-al-start',
                        }, {
                            value: 'flex-end',
                            title: 'End',
                            className: 'icons-flex icon-al-end',
                        }, {
                            value: 'stretch',
                            title: 'Stretch',
                            className: 'icons-flex icon-al-str',
                        }, {
                            value: 'center',
                            title: 'Center',
                            className: 'icons-flex icon-al-center',
                        }],
                    }]
                }]
            },
            plugins: [
                'gjs-blocks-basic',
                'grapesjs-plugin-forms',
                'grapesjs-component-countdown',
                'grapesjs-plugin-export',
                'grapesjs-tabs',
                'grapesjs-custom-code',
                'grapesjs-touch',
                'grapesjs-parser-postcss',
                'grapesjs-tooltip',
                'grapesjs-tui-image-editor',
                'grapesjs-typed',
                'grapesjs-style-bg',
                'grapesjs-preset-webpage',
                'grapesjs-code-editor',
                'grapesjs-navbar',
                'grapesjs-component-code-editor',
                'grapesjs-indexeddb-ui'
            ],
            pluginsOpts: {
                'gjs-blocks-basic': {
                    flexGrid: true
                },
                'grapesjs-plugin-forms': {},
                'grapesjs-component-countdown': {},
                'grapesjs-plugin-export': {},
                'grapesjs-tabs': {
                    tabsBlock: {
                        category: 'Navigation'
                    }
                },
                'grapesjs-custom-code': {},
                'grapesjs-touch': {},
                'grapesjs-parser-postcss': {},
                'grapesjs-tooltip': {},
                'grapesjs-tui-image-editor': {
                    script: [
                        'https://uicdn.toast.com/tui.code-snippet/v1.5.2/tui-code-snippet.min.js',
                        'https://uicdn.toast.com/tui-color-picker/v2.2.7/tui-color-picker.min.js',
                        'https://uicdn.toast.com/tui-image-editor/v3.15.2/tui-image-editor.min.js'
                    ],
                    style: [
                        'https://uicdn.toast.com/tui-color-picker/v2.2.7/tui-color-picker.min.css',
                        'https://uicdn.toast.com/tui-image-editor/v3.15.2/tui-image-editor.min.css',
                    ],
                },
                'grapesjs-typed': {
                    block: {
                        category: 'Navigation',
                        content: {
                            type: 'typed',
                            'type-speed': 40,
                            strings: ['Text row one', 'Text row two', 'Text row three'],
                        }
                    }
                },
                'grapesjs-style-bg': {},
                'grapesjs-preset-webpage': {
                    showStylesOnChange: 0,
                    modalImportTitle: 'Import Template',
                    modalImportLabel: '<div style="margin-bottom: 10px; font-size: 13px;">Paste here your HTML/CSS and click Import</div>',
                    modalImportContent: function(editor) {
                        return editor.getHtml() + '<style>' + editor.getCss() + '</style>'
                    },
                },
                'grapesjs-code-editor': {
                    blockPage: block
                },
                'grapesjs-navbar': {},
                'grapesjs-component-code-editor': {},
                'grapesjs-indexeddb-ui': {}
            }
        });

        // Add custom translations
        editor.I18n.addMessages({
            en: {
                styleManager: {
                    properties: {
                        'background-repeat': 'Repeat',
                        'background-position': 'Position',
                        'background-attachment': 'Attachment',
                        'background-size': 'Size',
                    }
                },
            }
        });

        // Panel and command configurations
        var pn = editor.Panels;
        var modal = editor.Modal;
        var cmdm = editor.Commands;

        // Clear canvas command
        cmdm.add('canvas-clear', function() {
            if (confirm('Are you sure to clean the canvas?')) {
                editor.runCommand('core:canvas-clear');
                setTimeout(function() {
                    localStorage.clear()
                }, 0);
            }
        });

        // Open info modal
        var mdlClass = 'gjs-mdl-dialog-sm';
        var infoContainer = document.getElementById('info-panel') || document.createElement('div');
        infoContainer.id = 'info-panel';
        cmdm.add('open-info', function() {
            var mdlDialog = document.querySelector('.gjs-mdl-dialog');
            mdlDialog.className += ' ' + mdlClass;
            infoContainer.style.display = 'block';
            modal.setTitle('About this demo');
            modal.setContent(infoContainer);
            modal.open();
            modal.getModel().once('change:open', function() {
                mdlDialog.className = mdlDialog.className.replace(mdlClass, '');
            });
        });

        // Add custom buttons to panels
        pn.addButton('options', {
            id: 'open-info',
            className: 'fa fa-question-circle',
            command: function() {
                editor.runCommand('open-info')
            },
            attributes: {
                'title': 'About',
                'data-tooltip-pos': 'bottom'
            },
        });

        [
            ['sw-visibility', 'Show Borders'],
            ['preview', 'Preview'],
            ['fullscreen', 'Fullscreen'],
            ['export-template', 'Export'],
            ['undo', 'Undo'],
            ['redo', 'Redo'],
            ['gjs-open-import-webpage', 'Import'],
            ['canvas-clear', 'Clear canvas']
        ].forEach(function(item) {
            pn.getButton('options', item[0])?.set('attributes', {
                title: item[1],
                'data-tooltip-pos': 'bottom'
            });
        });

        [
            ['open-sm', 'Style Manager'],
            ['open-layers', 'Layers'],
            ['open-blocks', 'Blocks']
        ].forEach(function(item) {
            pn.getButton('views', item[0])?.set('attributes', {
                title: item[1],
                'data-tooltip-pos': 'bottom'
            });
        });

        pn.addButton('views', {
            attributes: {
                title: 'Edit Code'
            },
            className: 'fa fa-file-code-o',
            command: 'code-editor',
            togglable: false,
            id: 'code-editor'
        });

        pn.addButton('options', [{
            id: 'save-page',
            className: 'fa fa-save',
            command: 'save-page',
            attributes: {
                title: 'Save Page'
            }
        }]);

        // Save page command
        editor.Commands.add('save-page', {
            run(editor) {
                const html = editor.getHtml();
                const css = editor.getCss();
                const components = editor.getComponents();
                const styles = editor.getStyle();
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ||
                    '{{ csrf_token() }}';
                fetch('/pages', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            title: 'My Page',
                            html,
                            css,
                            components,
                            styles
                        })
                    })
                    .then(res => {
                        if (!res.ok) {
                            throw new Error(`HTTP error! status: ${res.status}`);
                        }
                        return res.json();
                    })
                    .then(res => {
                        toastr.success('Page saved with ID: ' + res.id);
                    })
                    .catch(error => {
                        console.error('Save page failed:', error);
                        toastr.error('Failed to save page: ' + error.message);
                    });
            }
        });

        pn.addButton('options', [{
            id: 'save-component',
            className: 'fa fa-cube',
            command: 'save-component',
            attributes: {
                title: 'Save as Component'
            }
        }]);

        // Save component command
        editor.Commands.add('save-component', {
            run(editor) {
                const selected = editor.getSelected();
                if (!selected) {
                    toastr.error('Select something first');
                    return;
                }
                const name = prompt('Component name:');
                if (!name) return;
                const html = editor.getHtml({
                    component: selected
                });
                const css = editor.getCss() || '';
                const component = `<style>${css}</style>${html}`;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ||
                    '{{ csrf_token() }}';

                const saveComponent = (thumbnail = null) => {
                    fetch("{{ url('admin/reusable-components') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                name,
                                component,
                                thumbnail
                            })
                        })
                        .then(res => {
                            if (!res.ok) {
                                throw new Error(`HTTP error! status: ${res.status}`);
                            }
                            return res.json();
                        })
                        .then(res => {
                            toastr.success('Component saved with ID: ' + res.id);
                            editor.BlockManager.add(`block-${res.id}`, {
                                label: res.label,
                                content: res.content,
                                category: 'Reusable',
                                media: res.thumbnail ?
                                    `<img src="${res.thumbnail}" style="max-width: 100px; max-height: 100px;" />` :
                                    '<div style="width: 100px; height: 100px; background: #ccc; display: flex; align-items: center; justify-content: center;">No Thumbnail</div>'
                            });
                        })
                        .catch(err => {
                            console.error('Save component failed:', err);
                            toastr.error('Failed to save component: ' + err.message);
                        });
                };

                const el = selected.getEl();
                if (!el) {
                    toastr.error('Cannot capture component: No DOM element found');
                    return;
                }

                if (typeof html2canvas === 'undefined') {
                    console.warn('html2canvas is not loaded; saving without thumbnail');
                    toastr.warning('Thumbnail generation unavailable; saving without thumbnail');
                    saveComponent(null);
                    return;
                }

                html2canvas(el, {
                    scale: 1,
                    backgroundColor: '#ffffff',
                    logging: false,
                }).then(canvas => {
                    const thumbnail = canvas.toDataURL('image/png');
                    saveComponent(thumbnail);
                }).catch(err => {
                    console.error('Thumbnail generation failed:', err);
                    toastr.warning('Failed to generate thumbnail; saving without thumbnail');
                    saveComponent(null);
                });
            }
        });

        // Fetch reusable components
        fetch("{{ url('admin/reusable-components') }}")
            .then(res => {
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                data.blocks.forEach(block => {
                    editor.BlockManager.add(`block-${block.id}`, {
                        label: block.label,
                        content: block.content,
                        category: 'Reusable',
                        media: block.thumbnail ?
                            `<img src="${block.thumbnail}" style="max-width: 100px; max-height: 100px;" />` :
                            '<div style="width: 100px; height: 100px; background: #ccc; display: flex; align-items: center; justify-content: center;">No Thumbnail</div>'
                    });
                });
            })
            .catch(error => {
                console.error('Failed to load reusable components:', error);
                toastr.error('Failed to load reusable components');
            });


        // Editor load event
        editor.on('load', () => {
            var $ = grapesjs.$;
            const blockManager = editor.BlockManager;

            // Fetch and populate previous images
            fetch('/api/images', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    },
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(images => {
                    //console.log('Fetched images:', images); // Debug
                    const assetManager = editor.AssetManager;
                    images.forEach(image => {
                        assetManager.add({
                            src: image.src,
                            type: 'image',
                            name: image.name || image.src.split('/').pop(),
                        });
                    });
                    //console.log('Asset manager contents:', assetManager.getAll().map(asset => asset.toJSON())); // Debug
                })
                .catch(error => {
                    console.error('Failed to load images:', error);
                    toastr.error('Failed to load previous images: ' + error.message);
                });

            // Panel configurations
            pn.getButton('options', 'sw-visibility').set('active', 1);
            var openTmBtn = pn.getButton('views', 'open-tm');
            openTmBtn && openTmBtn.set('active', 1);
            var openSm = pn.getButton('views', 'open-sm');
            openSm && openSm.set('active', 1);
            pn.removeButton('views', 'open-tm');

            // Traits sector
            var traitsSector = $('<div class="gjs-sm-sector no-select">' +
                '<div class="gjs-sm-sector-title"><span class="icon-settings fa fa-cog"></span> <span class="gjs-sm-sector-label">Settings</span></div>' +
                '<div class="gjs-sm-properties" style="display: none;"></div></div>');
            var traitsProps = traitsSector.find('.gjs-sm-properties');
            var traitsEl = $('.gjs-trt-traits');
            if (traitsEl.length) {
                traitsProps.append(traitsEl);
            } else {
                console.warn('Traits panel (.gjs-trt-traits) not found; skipping append.');
            }
            $('.gjs-sm-sectors').before(traitsSector);
            traitsSector.find('.gjs-sm-sector-title').on('click', function() {
                var traitStyle = traitsProps.get(0).style;
                var hidden = traitStyle.display == 'none';
                traitStyle.display = hidden ? 'block' : 'none';
            });

            var openBlocksBtn = editor.Panels.getButton('views', 'open-blocks');
            openBlocksBtn && openBlocksBtn.set('active', 1);

            // Component selected event
            editor.on('component:selected', () => {
                const btnOpenCode = editor.Panels.getButton('views', 'code-editor');
                if (!btnOpenCode.active) {
                    const openSmBtn = editor.Panels.getButton('views', 'open-sm');
                    openSmBtn.set('active', true);
                }
            });

            // Navigation Blocks
            blockManager.add('dropdown-menu', {
                label: 'Dropdown Menu',
                content: `
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Dropdown Menu
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Item 1</a></li>
                    <li><a class="dropdown-item" href="#">Item 2</a></li>
                    <li><a class="dropdown-item" href="#">Item 3</a></li>
                </ul>
            </div>
        `,
                category: 'Navigation'
            });
            blockManager.add('menu', {
                label: 'Menu',
                content: `
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <a class="navbar-brand" href="#">Navbar</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
                    </ul>
                </div>
            </nav>
        `,
                category: 'Navigation'
            });
            blockManager.add('menu-link', {
                label: 'Menu Link',
                content: '<a class="nav-link" href="#">Menu Link</a>',
                category: 'Navigation'
            });
            blockManager.add('alert', {
                label: 'Alert',
                content: '<div class="alert alert-info" role="alert">This is an alert message.</div>',
                category: 'Navigation'
            });
            blockManager.add('link', {
                label: 'Link',
                content: '<a href="#" class="link">Link</a>',
                category: 'Navigation'
            });
            blockManager.add('tabs', {
                label: 'Tabs',
                content: `
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#tab1">Tab 1</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tab2">Tab 2</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab1">Tab 1 content</div>
                <div class="tab-pane" id="tab2">Tab 2 content</div>
            </div>
        `,
                category: 'Navigation'
            });
            blockManager.add('tab', {
                label: 'Tab',
                content: `
            <div class="tab-pane" id="tab">Tab content</div>
        `,
                category: 'Navigation'
            });
            blockManager.add('badge', {
                label: 'Badge',
                content: '<span class="badge bg-primary">Badge</span>',
                category: 'Navigation'
            });
            blockManager.add('card', {
                label: 'Card',
                content: `
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">Card Title</h5>
                    <p class="card-text">Some quick example text.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                </div>
            </div>
        `,
                category: 'Navigation'
            });
            blockManager.add('card-container', {
                label: 'Card Container',
                content: `
            <div class="card-group">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Card 1</h5>
                        <p class="card-text">Card content.</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Card 2</h5>
                        <p class="card-text">Card content.</p>
                    </div>
                </div>
            </div>
        `,
                category: 'Navigation'
            });
            blockManager.add('collapse', {
                label: 'Collapse',
                content: `
            <p>
                <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                    Toggle Collapse
                </a>
            </p>
            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    Collapsible content here.
                </div>
            </div>
        `,
                category: 'Navigation'
            });
            blockManager.add('dropdown-item', {
                label: 'Dropdown Item',
                content: '<a class="dropdown-item" href="#">Dropdown Item</a>',
                category: 'Navigation'
            });
            blockManager.add('dropdown', {
                label: 'Dropdown',
                content: `
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Dropdown
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Item 1</a></li>
                    <li><a class="dropdown-item" href="#">Item 2</a></li>
                </ul>
            </div>
        `,
                category: 'Navigation'
            });

            // Typography Blocks
            blockManager.add('header', {
                label: 'Header',
                content: '<h1>Header</h1>',
                category: 'Typography'
            });
            blockManager.add('paragraph', {
                label: 'Paragraph',
                content: '<p>This is a paragraph.</p>',
                category: 'Typography'
            });
            blockManager.add('strong-text', {
                label: 'Strong Text',
                content: '<strong>Strong Text</strong>',
                category: 'Typography'
            });
            blockManager.add('text', {
                label: 'Text',
                content: '<div class="text">Text Block</div>',
                category: 'Typography'
            });
            blockManager.add('small-text', {
                label: 'Small Text',
                content: '<small>Small Text</small>',
                category: 'Typography'
            });
            blockManager.add('separator', {
                label: 'Separator',
                content: '<hr>',
                category: 'Typography'
            });

            // Forms Blocks
            blockManager.add('form', {
                label: 'Form',
                content: `
            <form>
                <div class="mb-3">
                    <label for="inputName" class="form-label">Name</label>
                    <input type="text" class="form-control" id="inputName" placeholder="Your Name">
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        `,
                category: 'Forms'
            });
            blockManager.add('input', {
                label: 'Input',
                content: '<input type="text" class="form-control" placeholder="Input">',
                category: 'Forms'
            });
            blockManager.add('file', {
                label: 'File',
                content: '<input type="file" class="form-control">',
                category: 'Forms'
            });
            blockManager.add('form-group', {
                label: 'Form Group',
                content: `
            <div class="mb-3">
                <label for="formInput" class="form-label">Label</label>
                <input type="text" class="form-control" id="formInput" placeholder="Input">
            </div>
        `,
                category: 'Forms'
            });
            blockManager.add('textarea', {
                label: 'Textarea',
                content: '<textarea class="form-control" placeholder="Textarea"></textarea>',
                category: 'Forms'
            });
            blockManager.add('select', {
                label: 'Select',
                content: `
            <select class="form-select">
                <option>Option 1</option>
                <option>Option 2</option>
                <option>Option 3</option>
            </select>
        `,
                category: 'Forms'
            });
            blockManager.add('checkbox', {
                label: 'Checkbox',
                content: `
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="checkbox">
                <label class="form-check-label" for="checkbox">Checkbox</label>
            </div>
        `,
                category: 'Forms'
            });
            blockManager.add('radio', {
                label: 'Radio',
                content: `
            <div class="form-check">
                <input class="form-check-input" type="radio" name="radio" id="radio">
                <label class="form-check-label" for="radio">Radio</label>
            </div>
        `,
                category: 'Forms'
            });
            blockManager.add('label', {
                label: 'Label',
                content: '<label class="form-label">Label</label>',
                category: 'Forms'
            });
            blockManager.add('button', {
                label: 'Button',
                content: '<button type="button" class="btn btn-primary">Button</button>',
                category: 'Forms'
            });
            blockManager.add('button-group', {
                label: 'Button Group',
                content: `
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-primary">Button 1</button>
                <button type="button" class="btn btn-primary">Button 2</button>
            </div>
        `,
                category: 'Forms'
            });
            blockManager.add('button-toolbar', {
                label: 'Button Toolbar',
                content: `
            <div class="btn-toolbar" role="toolbar">
                <div class="btn-group me-2" role="group">
                    <button type="button" class="btn btn-primary">1</button>
                    <button type="button" class="btn btn-primary">2</button>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-primary">3</button>
                </div>
            </div>
        `,
                category: 'Forms'
            });

            // Custom Blocks (Templates)
            blockManager.add('hero-section', {
                label: 'Hero Section',
                content: `<section class="hero"><h1>Hero Title</h1><p>Hero description</p></section>`,
                category: 'Templates'
            });
            blockManager.add('video-embed', {
                label: 'Video Embed',
                content: `<div class="video"><iframe src="https://www.youtube.com/embed/VIDEO_ID" frameborder="0" allowfullscreen></iframe></div>`,
                category: 'Templates'
            });
            blockManager.add('quote-block', {
                label: 'Quote',
                content: `<blockquote class="quote">"This is a quote block."</blockquote>`,
                category: 'Templates'
            });
            blockManager.add('contact-form', {
                label: 'Contact Form',
                content: `
            <form>
                <input type="text" placeholder="Name" />
                <input type="email" placeholder="Email" />
                <textarea placeholder="Message"></textarea>
                <button type="submit">Send</button>
            </form>
        `,
                category: 'Templates'
            });
            blockManager.add('feature-boxes', {
                label: 'Feature Boxes',
                content: `
            <div class="features">
                <div class="feature">Feature 1</div>
                <div class="feature">Feature 2</div>
                <div class="feature">Feature 3</div>
            </div>
        `,
                category: 'Templates'
            });
        });
    </script>
</body>

</html>
