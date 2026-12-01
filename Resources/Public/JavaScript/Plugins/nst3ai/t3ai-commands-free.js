import * as UI from "@ckeditor/ckeditor5-ui";
import * as Core from "@ckeditor/ckeditor5-core";
import AjaxRequest from "@typo3/core/ajax/ajax-request.js";
import Notification from "@typo3/backend/notification.js";
import Modal from "@typo3/backend/modal.js";

export class T3AiCommandsFree extends Core.Plugin {
  static pluginName = "t3aicommandsfree";

  init() {
    const editor = this.editor;
    editor.ui.componentFactory.add(T3AiCommandsFree.pluginName, (locale) => {
      const button = new UI.ButtonView(locale);
      button.set({ label: "T3AI Commands", withText: false, tooltip: "T3AI Commands (Free)" });
      button.on("execute", () => this.openPanel(editor));
      return button;
    });
  }

  openPanel(editor) {
    const url = TYPO3.settings.ajaxUrls.rte_command_template;
    if (!url) {
      Notification.error("T3AI", "RTE command route missing.");
      return;
    }
    new AjaxRequest(url).get().then(async (response) => {
      const html = await response.resolve();
      Modal.advanced({
        title: "T3AI Commands",
        content: html,
        size: Modal.sizes?.medium || "medium",
      });
      setTimeout(() => {
        const run = document.getElementById("ns-t3ai-rte-command-run");
        const select = document.getElementById("ns-t3ai-rte-command-select");
        if (!run || !select) return;
        run.onclick = () => {
          const selected = editor.model.document.selection;
          let text = "";
          for (const item of selected.getSelectedBlocks?.() || []) {
            // fallback: use editor data selection via DOM
          }
          text = window.getSelection()?.toString() || "";
          if (!text) {
            Notification.warning("T3AI", "Select text in the editor first.");
            return;
          }
          const prompt = (select.value || "") + text;
          new AjaxRequest(TYPO3.settings.ajaxUrls.rte_content_generation)
            .post({ prompt, featureKey: "rte.commands" })
            .then(async (res) => {
              const body = await res.resolve();
              if (!body?.success) {
                Notification.error("T3AI", body?.error || "Failed");
                return;
              }
              const content = body.generatedContent || "";
              editor.model.change((writer) => {
                const insert = writer.createText(content.replace(/<[^>]+>/g, " ").trim());
                editor.model.insertContent(insert);
              });
              Modal.dismiss();
            });
        };
      }, 200);
    });
  }
}