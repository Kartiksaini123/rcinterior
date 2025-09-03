import './bootstrap';
import CKEDITOR from 'ckeditor4';

document.addEventListener("DOMContentLoaded", function () {
    CKEDITOR.replace('description');
});