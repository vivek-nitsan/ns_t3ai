import AjaxRequest from "@typo3/core/ajax/ajax-request.js";
import Notification from "@typo3/backend/notification.js";

document.addEventListener("click", (event) => {
  const btn = event.target.closest(".t3ai-free-tca-suggest-btn");
  if (!btn) return;
  event.preventDefault();
  const url = TYPO3.settings.ajaxUrls.tca_field_suggestion;
  if (!url) {
    Notification.error("T3AI", "TCA suggestion route missing.");
    return;
  }
  new AjaxRequest(url)
    .post({
      pageId: btn.getAttribute("data-page-id"),
      tableName: btn.getAttribute("data-table-name"),
      fieldName: btn.getAttribute("data-field-name"),
      prompt: btn.getAttribute("data-prompt") || "",
    })
    .then(async (response) => {
      const body = await response.resolve();
      if (!body?.success) {
        Notification.error("T3AI", body?.error || "Suggestion failed.");
        return;
      }
      Notification.success("T3AI", "Suggestion ready — copy from the dialog / response.");
      if (body.output) {
        console.info("T3AI Free TCA suggestion", body.output);
      }
    })
    .catch(() => Notification.error("T3AI", "Suggestion failed."));
});