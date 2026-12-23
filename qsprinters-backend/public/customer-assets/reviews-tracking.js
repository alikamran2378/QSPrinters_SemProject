(function () {
  'use strict';

  const api = (path) =>
    (window.QS_API_BASE || '').replace(/\/$/, '') + '/api/' + path;

  const byId = (id) => document.getElementById(id);

  //Review kay baad message show karna aur error ya success
  function feedback(node, message, kind) {
    if (!node) return;

    node.textContent = message || '';
    node.className = 'qs-form-feedback' + (kind ? ' is-' + kind : '');
  }

  function renderReviews(items) {
    const list = byId('qsReviewsList');
    if (!list) return;

    list.replaceChildren();

    if (!Array.isArray(items) || !items.length) {
      const note = document.createElement('div');
      note.className = 'qs-review-sample-note';
      note.textContent = 'Illustrative examples — not published customer reviews';
      list.appendChild(note);

      const samples = [
        {
          rating: 5,
          message: 'Clear communication, careful attention to detail, and a smooth ordering experience. Your feedback could appear here once approved.'
        },
        {
          rating: 5,
          message: 'A useful space to highlight print quality, timely updates, and friendly service. Share your own experience using the review form.'
        },
        {
          rating: 4,
          message: 'We value every suggestion. Customer feedback helps us keep improving our printing and service experience.'
        }
      ];

      samples.forEach((sample, index) => {
        const card = document.createElement('article');
        card.className = 'qs-review-card is-sample';

        const top = document.createElement('div');
        top.className = 'd-flex flex-wrap justify-content-between align-items-center gap-2';

        const heading = document.createElement('h3');
        heading.textContent = ['Print Quality', 'Customer Service', 'Overall Experience'][index];

        const stars = document.createElement('span');
        stars.className = 'qs-review-stars';
        stars.textContent = '★'.repeat(sample.rating) + '☆'.repeat(5 - sample.rating);

        top.append(heading, stars);

        const message = document.createElement('p');
        message.className = 'qs-review-message';
        message.textContent = sample.message;

        const label = document.createElement('span');
        label.className = 'qs-review-sample-label';
        label.textContent = 'Sample content';

        card.append(top, message, label);
        list.appendChild(card);
      });

      return;
    }

    items.forEach((review) => {
      const card = document.createElement('article');
      card.className = 'qs-review-card';

      const top = document.createElement('div');
      top.className = 'd-flex flex-wrap justify-content-between align-items-center gap-2';

      const name = document.createElement('h3');
      name.textContent = review.customer_name || 'Customer';

      const stars = document.createElement('span');
      const rating = Math.max(0, Math.min(5, Number(review.rating) || 0));

      stars.className = 'qs-review-stars';
      stars.setAttribute('aria-label', rating + ' out of 5 stars');
      stars.textContent = '★'.repeat(rating) + '☆'.repeat(5 - rating);

      top.append(name, stars);

      const message = document.createElement('p');
      message.className = 'qs-review-message';
      message.textContent = review.message || '';

      const date = document.createElement('div');
      date.className = 'qs-review-date mt-2';

      const parsed = review.created_at ? new Date(review.created_at) : null;

      date.textContent =
        parsed && !Number.isNaN(parsed.getTime())
          ? parsed.toLocaleDateString(undefined, {
              day: 'numeric',
              month: 'short',
              year: 'numeric'
            })
          : '';

      card.append(top, message, date);
      list.appendChild(card);
    });
  }

  async function loadReviews() {
    const list = byId('qsReviewsList');
    if (!list) return;

    try {
      const response = await fetch(api('reviews'), {
        headers: { Accept: 'application/json' }
      });

      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        throw new Error(data.message || 'Could not load reviews.');
      }

      renderReviews(data.reviews || []);

    } catch (_) {
      list.textContent =
        'Customer reviews are temporarily unavailable. Please try again later.';
    }
  }

  const reviewForm = byId('qsReviewForm');

  if (reviewForm) {
    reviewForm.addEventListener('submit', async (event) => {
      event.preventDefault();

      if (!reviewForm.reportValidity()) return;

      const submit = byId('qsReviewSubmit');
      const note = byId('qsReviewFeedback');

      submit.disabled = true;
      feedback(note, 'Submitting your review...', '');

      try {
        const response = await fetch(api('reviews'), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json'
          },
          body: JSON.stringify({
            customer_name: byId('qsReviewName').value.trim(),
            rating: Number(byId('qsReviewRating').value),
            message: byId('qsReviewMessage').value.trim()
          })
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
          throw new Error(data.message || 'Please check the details and try again.');
        }

        reviewForm.reset();

        feedback(
          note,
          data.message || 'Thank you. Your review has been sent for approval.',
          'success'
        );

      } catch (error) {
        feedback(note, error.message || 'Could not submit your review.', 'error');

      } finally {
        submit.disabled = false;
      }
    });

    loadReviews();
  }

  // TRACK ORDER

  function renderTracking(order) {
    const result = byId('qsTrackingResult');
    result.replaceChildren(); // Clear previous results

    const card = document.createElement('div');
    card.className = 'qs-tracking-result-card';

    const title = document.createElement('h3');
    title.className = 'h5 mb-3';
    title.textContent = 'Order ' + (order.reference || 'Details');

    card.appendChild(title);

    const meta = document.createElement('div');
    meta.className = 'qs-tracking-meta';

    [
      ['Order Date', order.order_date || '—'],
      ['Category', order.category || '—'],
      ['Current Status', order.status || '—']
    ].forEach(([label, value]) => {
      const item = document.createElement('div');

      const small = document.createElement('small');
      small.textContent = label;

      const strong = document.createElement('strong');
      strong.textContent = value;

      item.append(small, strong);
      meta.appendChild(item);
    });

    card.appendChild(meta);

    if (order.cancelled) {
      const cancelled = document.createElement('div');

      cancelled.className = 'qs-cancelled mt-3';
      cancelled.textContent =
        'This order has been cancelled. Please contact QS Printers if you need assistance.';

      card.appendChild(cancelled);

    } else if (
      Array.isArray(order.progress_steps) &&
      Number.isInteger(order.current_step)
    ) {
      const progress = document.createElement('ol');
      progress.className = 'qs-progress';

      order.progress_steps.forEach((step, index) => {
        const item = document.createElement('li');
        item.textContent = step;

        if (index < order.current_step) {
          item.classList.add('done');
        }

        if (index === order.current_step) {
          item.classList.add('current');
        }

        progress.appendChild(item);
      });

      card.appendChild(progress);
    }

    if (order.expected_next_step) {
      const next = document.createElement('p');

      next.className = 'qs-next-step mt-3 mb-0';
      next.textContent = 'Next update: ' + order.expected_next_step;

      card.appendChild(next);
    }

    result.appendChild(card);
  }

  const trackingForm = byId('qsTrackingForm');

  if (trackingForm) {
    trackingForm.addEventListener('submit', async (event) => {
      event.preventDefault();

      if (!trackingForm.reportValidity()) return;

      const submit = byId('qsTrackingSubmit');
      const note = byId('qsTrackingFeedback');

      byId('qsTrackingResult').replaceChildren();

      submit.disabled = true;
      feedback(note, 'Checking your order...', '');

      try {
        const response = await fetch(api('track-order'), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json'
          },
          body: JSON.stringify({
            reference: byId('qsTrackingReference').value.trim(),
            email: byId('qsTrackingEmail').value.trim()
          })
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
          throw new Error(data.message || 'Order could not be found.');
        }

        feedback(note, '', '');
        renderTracking(data.order || {});

      } catch (error) {
        feedback(note, error.message || 'Could not track this order.', 'error');

      } finally {
        submit.disabled = false;
      }
    });
  }

})();
