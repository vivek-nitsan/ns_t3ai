import * as UI from "@ckeditor/ckeditor5-ui";
import * as Core from "@ckeditor/ckeditor5-core";
import AjaxRequest from "@typo3/core/ajax/ajax-request.js";
import Notification from "@typo3/backend/notification.js";
import Modal from "@typo3/backend/modal.js";

export class T3AiAssistanceFree extends Core.Plugin {
  static pluginName = "t3aiassistancefree";

  init() {
    const editor = this.editor;
    editor.ui.componentFactory.add(T3AiAssistanceFree.pluginName, (locale) => {
      const button = new UI.ButtonView(locale);
      button.set({ label: "T3AI Assist", withText: false, tooltip: "T3AI Assistance (Free)" });
      button.on("execute", () => this.openPanel(editor));
      return button;
    });
  }

  openPanel(editor) {
    const url = TYPO3.settings.ajaxUrls.rte_assistance_template;
    if (!url) {
      Notification.error("T3AI", "RTE assistance route missing.");
      return;
    }
    new AjaxRequest(url).get().then(async (response) => {
      const html = await response.resolve();
      Modal.advanced({
        title: "T3AI Assistance",
        content: html,
        size: Modal.sizes?.medium || "medium",
      });
      setTimeout(() => {
        const run = document.getElementById("ns-t3ai-rte-assistance-run");
        const input = document.getElementById("ns-t3ai-rte-assistance-prompt");
        if (!run || !input) return;
        run.onclick = () => {
          const help = (input.value || "").trim();
          const selected = window.getSelection()?.toString() || "";
          if (!help) {
            Notification.warning("T3AI", "Enter an assistance prompt.");
            return;
          }
          const prompt = help + (selected ? "\n\n" + selected : "");
          new AjaxRequest(TYPO3.settings.ajaxUrls.rte_content_generation)
            .post({ prompt, featureKey: "rte.assistance" })
            .then(async (res) => {
              const body = await res.resolve();
              if (!body?.success) {
                Notification.error("T3AI", body?.error || "Failed");
                return;
              }
              const content = (body.generatedContent || "").replace(/<[^>]+>/g, " ").trim();
              editor.model.change((writer) => {
                editor.model.insertContent(writer.createText(content));
              });
              Modal.dismiss();
            });
        };
      }, 200);
    });
  }
}