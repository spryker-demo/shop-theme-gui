require('codemirror/mode/css/css.js');
require('summernote');

class SprykerYvesCssEditor {
    constructor(editorClassname) {
        this.cssEditor = document.querySelector(editorClassname);
        this.editorClassname = editorClassname;
        this.initialize();
    }

    initialize() {
        const cssTab = document.querySelector('#tab-content-css');
        const styles = 'display: block; position: absolute; top: 0; left: 0;';
        cssTab.style.cssText = styles;
        $(this.cssEditor).summernote({
            height: 300,
            maxHeight: 600,
            focus: true,
            toolbar: [],
            codemirror: {
                value: this.cssEditor.value,
            },
            callbacks: {
                onBlurCodeview: (contents, $editable) => {
                    this.cssEditor.value = contents;
                },

                onInit: (contents) => {
                    $(this.cssEditor).summernote('codeview.activate');
                },
            },
        });

        cssTab.style.cssText = '';

        // this.cssEditor.dispatchEvent(new Event('click'));
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const editor = new SprykerYvesCssEditor('.js-spryker-css-editor');
});
