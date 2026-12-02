import './bootstrap';

import '../css/app.css'

import flatpickr from "flatpickr";

// Import all of Bootstrap’s JS
import * as bootstrap from 'bootstrap'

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

    const deleteModal = document.getElementById('deleteConfirmModal');
    const deleteForm = document.getElementById('delete-confirm-form');
    const deleteTitle = document.getElementById('delete-item-title');

    if(deleteModal && deleteForm) {
        deleteModal.addEventListener('show.bs.modal', (event) => {
            const triggerBtn = event.relatedTarget;
            if(!triggerBtn) return;

            deleteForm.action = triggerBtn.getAttribute('data-action') || '';
            if(deleteTitle) {
                deleteTitle.textContent = triggerBtn.getAttribute('data-title') || '';
            }
        });
    }
});
