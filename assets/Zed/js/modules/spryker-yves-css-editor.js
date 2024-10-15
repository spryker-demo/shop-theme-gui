require('codemirror/mode/css/css.js');
require('summernote');

class SprykerYvesCssEditor {
    constructor(editorClassname) {
        this.cssEditor = document.querySelector(editorClassname);
        this.initialize();
    }

    initialize() {
        $(this.cssEditor).summernote({
            height: 300,
            maxHeight: 600,
            focus: true,
            toolbar: [],
            codemirror: {
                mode: 'text/css',
            },
        });

        $(this.cssEditor).summernote('codeview.activate');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const editor = new SprykerYvesCssEditor('.js-spryker-css-editor');
});
