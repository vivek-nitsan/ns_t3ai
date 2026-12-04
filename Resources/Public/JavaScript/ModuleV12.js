import AjaxRequest from "@typo3/core/ajax/ajax-request.js";
import Notification from "@typo3/backend/notification.js";

document.addEventListener('click', (event) => {
  const genBtn = event.target.closest('.ns-t3ai-seo-generation-btn');
  if (genBtn) {
    event.preventDefault();
    sendAjaxRequest(
      genBtn.getAttribute('data-page-id'),
      genBtn.getAttribute('data-field-name'),
      genBtn
    );
    return;
  }
  const setBtn = event.target.closest('.ns-t3ai-seo-set-btn');
  if (setBtn) {
    event.preventDefault();
    const fieldName = setBtn.getAttribute('data-field-name');
    const pageId = setBtn.getAttribute('data-page-id');
    const radios = document.getElementsByName('generated' + fieldName + 'Suggestions');
    let selectedText = '';
    for (const radio of radios) {
      if (radio.checked) {
        selectedText = radio.value;
        break;
      }
    }
    if (!selectedText) {
      Notification.warning('T3AI', 'Select a suggestion first.');
      return;
    }
    sendSaveRequest(pageId, fieldName, selectedText);
  }
});

function sendAjaxRequest(pageId, fieldName, button) {
  const routeKey = fieldName + '_generation';
  const url = TYPO3.settings.ajaxUrls[routeKey];
  if (!url) {
    Notification.error('T3AI', 'Missing AJAX route: ' + routeKey);
    return;
  }
  button.disabled = true;
  new AjaxRequest(url)
    .post({
      pageId: pageId,
      prompt: document.getElementById(fieldName + '_prompt')?.value || '',
      fieldName: fieldName,
    })
    .then(async (response) => {
      const body = await response.resolve();
      handleResponse(pageId, fieldName, body);
    })
    .catch(() => Notification.error('T3AI', 'Generation failed.'))
    .finally(() => { button.disabled = false; });
}

function handleResponse(pageId, fieldName, responseBody) {
  if (!responseBody?.success) {
    Notification.error('T3AI', responseBody?.error || 'Generation failed.');
    return;
  }
  const nav = document.querySelector('#nav_' + fieldName);
  if (nav) {
    nav.innerHTML = responseBody.output;
  }
  document.querySelectorAll('.ns-t3ai-seo-set-btn[data-field-name="' + fieldName + '"]').forEach((btn) => {
    btn.style.display = '';
  });
}

function sendSaveRequest(pageId, fieldName, suggestion) {
  new AjaxRequest(TYPO3.settings.ajaxUrls.save_request)
    .post({ pageId, fieldName, suggestion })
    .then(async (response) => {
      const body = await response.resolve();
      if (body?.success) {
        Notification.success('T3AI', 'Saved.');
      } else {
        Notification.error('T3AI', body?.error || 'Save failed.');
      }
    })
    .catch(() => Notification.error('T3AI', 'Save failed.'));
}