require('codemirror/mode/css/css.js');
require('summernote');

class SprykerYvesCssEditor {
    constructor(editorClassName) {
        debugger;
        this.cssEditor = document.querySelector(editorClassName);
        this.editorClassName = editorClassName;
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
                onBlurCodeview: (contents) => {
                    this.cssEditor.value = contents;
                },

                onInit: () => {
                    $(this.cssEditor).summernote('codeview.activate');
                },
            },
        });

        cssTab.style.cssText = '';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const editor = new SprykerYvesCssEditor('.js-spryker-css-editor');
});
