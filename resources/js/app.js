import './bootstrap';

import '../css/app.css'

import flatpickr from "flatpickr";

// Import all of Bootstrap’s JS
import * as bootstrap from 'bootstrap'

import Swal from 'sweetalert2';

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.flatpickr').forEach(el => flatpickr(el));

    const logoutBtn = document.getElementById('logout-btn');
    const logoutForm = document.getElementById('logout-form');

    if(logoutBtn && logoutForm) {
        logoutBtn.addEventListener('click', (e) => {
           e.preventDefault();
           logoutForm.submit();
        });
    }

    const flashSuccess = document.getElementById('flash-success');
    if(flashSuccess) {
        Swal.fire({
            icon: 'success',
            title: flashSuccess.getAttribute('data-title') || 'Success!',
            text: flashSuccess.getAttribute('data-message'),
            timer: 2500,
            showConfirmButton: false
        });
    }

    document.querySelectorAll('.js-delete-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            Swal.fire({
                title: form.getAttribute('data-title'),
                text: form.getAttribute('data-text'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: form.getAttribute('data-confirm'),
                cancelButtonText: form.getAttribute('data-cancel')
            }).then((result) => {
                if(result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
