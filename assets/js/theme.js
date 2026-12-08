(function () {
  'use strict';

  const header = document.querySelector('.fc-header');
  const menuToggle = document.querySelector('.fc-menu-toggle');
  const menu = document.querySelector('.fc-menu');
  const searchToggle = document.querySelector('.fc-search-toggle');
  const searchPanel = document.querySelector('.fc-search-panel');

  const updateHeader = () => {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 24);
  };
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  if (menuToggle && menu) {
    menuToggle.addEventListener('click', () => {
      const open = menu.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    });
    menu.addEventListener('click', (event) => {
      if (event.target.closest('a')) {
        menu.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  if (searchToggle && searchPanel) {
    searchToggle.addEventListener('click', () => {
      const open = searchPanel.classList.toggle('is-open');
      searchPanel.setAttribute('aria-hidden', String(!open));
      searchToggle.setAttribute('aria-expanded', String(open));
      if (open) searchPanel.querySelector('input')?.focus();
    });
  }

  const revealItems = document.querySelectorAll('.fc-reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          currentObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealItems.forEach((item) => observer.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }

  const grids = Array.from(document.querySelectorAll('[data-course-grid]'));
  if (grids.length) {
    const cards = grids.flatMap((grid) => Array.from(grid.querySelectorAll('.fc-course-card')));
    const search = document.getElementById('fc-course-search');
    const type = document.getElementById('fc-filter-type');
    const mode = document.getElementById('fc-filter-mode');
    const city = document.getElementById('fc-filter-city');
    const sort = document.getElementById('fc-filter-sort');
    const emptyStates = document.querySelectorAll('[data-no-results]');

    const applyFilters = () => {
      const term = (search?.value || '').trim().toLocaleLowerCase('id');
      const typeValue = type?.value || '';
      const modeValue = mode?.value || '';
      const cityValue = city?.value || '';
      let visible = 0;
      cards.forEach((card) => {
        const match = (!term || (card.dataset.title || '').includes(term))
          && (!typeValue || (typeValue === 'sertifikasi' ? !(card.dataset.type || '').startsWith('non') : (card.dataset.type || '').startsWith('non')))
          && (!modeValue || (card.dataset.mode || '').includes(modeValue))
          && (!cityValue || (card.dataset.city || '').includes(cityValue));
        card.hidden = !match;
        if (match) visible += 1;
      });
      emptyStates.forEach((empty) => empty.classList.toggle('is-visible', visible === 0));
    };

    [search, type, mode, city].filter(Boolean).forEach((input) => {
      input.addEventListener(input === search ? 'input' : 'change', applyFilters);
    });
    document.querySelector('[data-filter-submit]')?.addEventListener('click', applyFilters);
    search?.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
        applyFilters();
      }
    });
    sort?.addEventListener('change', () => {
      grids.forEach((grid) => {
        const original = Array.from(grid.querySelectorAll('.fc-course-card'));
        const sorted = [...original].sort((a, b) => {
          const titleA = a.dataset.title || '';
          const titleB = b.dataset.title || '';
          return sort.value === 'az' ? titleA.localeCompare(titleB, 'id') : original.indexOf(a) - original.indexOf(b);
        });
        sorted.forEach((card) => grid.appendChild(card));
      });
    });
  }

  const multiStepForm = document.querySelector('.fc-multistep-form');
  if (multiStepForm) {
    const steps = Array.from(multiStepForm.querySelectorAll('[data-form-step]'));
    const progress = Array.from(document.querySelectorAll('.fc-progress span'));
    const counter = document.querySelector('[data-step-counter]');
    const name = document.querySelector('[data-step-name]');
    const labels = ['Kebutuhan Pelatihan', 'Informasi Kontak', 'Konfirmasi'];
    let current = 0;

    const setStep = (index) => {
      current = Math.max(0, Math.min(index, steps.length - 1));
      steps.forEach((step, stepIndex) => {
        const active = stepIndex === current;
        step.classList.toggle('is-active', active);
        step.querySelectorAll('input, select, textarea').forEach((field) => {
          const wasRequired = field.dataset.wasRequired === 'true';
          if (active && wasRequired) field.required = true;
          else if (!active) field.required = false;
        });
      });
      progress.forEach((bar, barIndex) => bar.classList.toggle('is-active', barIndex <= current));
      if (counter) counter.textContent = `Langkah ${current + 1} dari ${steps.length}`;
      if (name) name.textContent = labels[current] || 'Konfirmasi';
      steps[current].querySelector('input, select, textarea')?.focus({ preventScroll: true });
    };

    multiStepForm.querySelectorAll('input[required],select[required],textarea[required]').forEach((field) => {
      field.dataset.wasRequired = 'true';
    });
    setStep(0);

    multiStepForm.querySelectorAll('[data-next]').forEach((button) => {
      button.addEventListener('click', () => {
        const fields = Array.from(steps[current].querySelectorAll('input, select, textarea'));
        const invalid = fields.find((field) => !field.checkValidity());
        if (invalid) {
          invalid.reportValidity();
          return;
        }
        setStep(current + 1);
      });
    });
    multiStepForm.querySelectorAll('[data-previous]').forEach((button) => {
      button.addEventListener('click', () => setStep(current - 1));
    });
    multiStepForm.addEventListener('submit', (event) => {
      const fields = Array.from(steps[current].querySelectorAll('input, select, textarea'));
      const invalid = fields.find((field) => !field.checkValidity());
      if (invalid) {
        event.preventDefault();
        invalid.reportValidity();
      }
    });
  }

  const courseParam = new URLSearchParams(window.location.search).get('pelatihan');
  const titleField = document.getElementById('fc_training_title');
  if (courseParam && titleField) titleField.value = courseParam;

  const status = new URLSearchParams(window.location.search).get('fc_status');
  if (status === 'success' || status === 'failed') {
    const toast = document.createElement('div');
    toast.className = `fc-toast${status === 'failed' ? ' is-error' : ''}`;
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    toast.textContent = status === 'success'
      ? (window.freshConsultant?.success || 'Permintaan Anda berhasil dikirim.')
      : (window.freshConsultant?.failed || 'Pesan belum dapat dikirim. Silakan coba kembali.');
    document.body.appendChild(toast);
    window.setTimeout(() => toast.remove(), 6500);
    const cleanUrl = new URL(window.location.href);
    cleanUrl.searchParams.delete('fc_status');
    window.history.replaceState({}, '', cleanUrl.toString());
  }

  const tabs = document.querySelectorAll('.fc-tabs a');
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      tabs.forEach((item) => item.classList.remove('is-active'));
      tab.classList.add('is-active');
    });
  });
})();
