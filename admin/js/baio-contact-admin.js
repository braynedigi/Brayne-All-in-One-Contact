(function () {
    function initPromptMemoFields() {
        if (!document.getElementById("prompt_memo")) {
            return;
        }
        var memoRow = '<div class="input-group mb-2"><input class="mb-1" type="text" name="prompt_memo[]" placeholder="Enter your Message"><div class="input-group-append"><button onclick="this.parentElement.parentElement.after(this.parentElement.parentElement.previousElementSibling)" type="button" class="mb-1 btn btn-success prompt_memo_up"><i class="fas fa-arrow-circle-up"></i></button><button onclick="this.parentElement.parentElement.before(this.parentElement.parentElement.nextElementSibling)" type="button" class="mb-1 btn btn-success prompt_memo_down"><i class="fas fa-arrow-circle-down"></i></button><button onclick="this.parentElement.parentElement.remove()" type="button" class="mb-1 btn btn-danger"><i class="fas fa-trash"></i></button></div></div>';
        document.querySelector("#prompt_memo button.add").addEventListener("click", function () {
            document.querySelector("#prompt_memo .add_here").insertAdjacentHTML("beforeend", memoRow);
        });
    }

    function initZendeskCodeParser() {
        var field = document.getElementById("zendesk_zopim_code");
        if (!field) {
            return;
        }
        field.addEventListener("input", function () {
            var widgetId = "";
            if (field.value.indexOf("zopim.com") !== -1) {
                widgetId = field.value;
                widgetId = widgetId.substr(widgetId.indexOf("zopim.com") + 11);
                widgetId = widgetId.substr(0, widgetId.indexOf('"'));
            } else if (field.value.indexOf("zdassets.com") !== -1) {
                widgetId = field.value;
                widgetId = widgetId.substr(widgetId.indexOf("static.zdassets.com") + 39);
                widgetId = widgetId.substr(0, widgetId.indexOf('"'));
            }
            if (field.value.indexOf('"https://v2.zopim.com/?' + widgetId + '"') !== -1 || field.value.indexOf('"https://static.zdassets.com/ekr/snippet.js?key=' + widgetId + '"') !== -1) {
                document.getElementById("zendesk_widget_id").value = widgetId;
                document.getElementById("zendesk_zopim_code_error").classList.add("d-none");
            } else {
                document.getElementById("zendesk_zopim_code_error").classList.remove("d-none");
            }
        });
    }

    function initCrispCodeParser() {
        var field = document.getElementById("crisp_code");
        if (!field) {
            return;
        }
        field.addEventListener("input", function () {
            var data = field.value;
            data = data.substr(data.indexOf("CRISP_WEBSITE_ID") + 18);
            data = data.substr(0, data.indexOf('"'));
            if (field.value.indexOf('CRISP_WEBSITE_ID="' + data + '"') !== -1) {
                document.getElementById("crisp_widget_id").value = data;
                document.getElementById("crisp_code_error").classList.add("d-none");
            } else {
                document.getElementById("crisp_code_error").classList.remove("d-none");
            }
        });
    }

    function initJivochatCodeParser() {
        var field = document.getElementById("jivochat_code");
        if (!field) {
            return;
        }
        field.addEventListener("input", function () {
            var data = field.value;
            data = data.substr(data.indexOf('<script src="//code.jivosite.com/widget/') + 40);
            data = data.substr(0, data.indexOf('" async></script>'));
            if (field.value.indexOf("code.jivosite.com/widget/" + data) !== -1) {
                document.getElementById("jivochat_widget_id").value = data;
                document.getElementById("jivochat_code_error").classList.add("d-none");
            } else {
                document.getElementById("jivochat_code_error").classList.remove("d-none");
            }
        });
    }

    function initExport() {
        var exportButton = document.getElementById("export");
        if (!exportButton) {
            return;
        }
        exportButton.addEventListener("click", function (event) {
            event.preventDefault();
            var exportItems = document.getElementById("export_items").checked;
            var exportSettings = document.getElementById("export_settings").checked;
            if (exportItems || exportSettings) {
                var payload = {};
                if (exportItems) {
                    payload.items = JSON.parse(document.getElementById("data_items").innerText);
                }
                if (exportSettings) {
                    payload.settings = JSON.parse(document.getElementById("data_settings").innerText);
                }
                var href = "data:text/json;charset=utf-8, " + encodeURIComponent(JSON.stringify(payload));
                var link = document.createElement("a");
                link.setAttribute("href", href);
                link.setAttribute("download", "baio_contact_data.json");
                document.body.appendChild(link);
                link.click();
                link.remove();
            } else {
                Swal.fire({
                    type: "error",
                    title: "Oops...",
                    text: "Looks like you forgot to select what to Export"
                });
            }
        });
    }

    function selectLocalTimezone() {
        var offsetHours = (new Date().getTimezoneOffset() / 60) * -1;
        var option = document.querySelector('#avail_timezone option[value="' + offsetHours + '"]');
        if (option) {
            option.selected = true;
        }
    }

    function highlightActiveMenu() {
        var current = window.location.href.split("#")[0];
        document.querySelectorAll(".baio-contact-menu a").forEach(function (link) {
            if (link.href === current) {
                link.classList.add("active");
            }
        });
    }

    function getItems() {
        return JSON.parse(document.getElementById("baio-contact-items").innerHTML);
    }

    function setItems(items) {
        document.getElementById("baio-contact-items").innerHTML = JSON.stringify(items);
    }

    function saveItems() {
        postAjax("save_baio_contact_items", document.getElementById("baio-contact-items").innerHTML);
    }

    function resetModalFields() {
        document.getElementById("item_title").value = "";
        document.getElementById("item_icon").value = "";
        document.querySelector("input[name=item_icon]").value = "";
        var iconField = document.querySelector("[name=item_icon]");
        if (iconField.querySelector("i")) {
            iconField.querySelector("i").className = "";
        }
        document.getElementById("item_url").value = "";
        document.getElementById("item_form").value = "";
        document.getElementById("item_shortcode").value = "";
        document.querySelector("#integration_field option[disabled]").selected = true;
        document.querySelectorAll(".baio_contact_integration_fields").forEach(function (field) {
            field.querySelectorAll("input").forEach(function (input) {
                input.value = "";
            });
        });
        document.querySelector(".integration_code").value = "";
        document.querySelector(".integration_code_error").classList.add("d-none");
        document.getElementById("agent_name").value = "";
        if (document.getElementById("agent_avatar")) {
            document.getElementById("agent_avatar_preview").removeAttribute("src");
            document.getElementById("agent_avatar_id").value = "";
        }
        ["mon", "tue", "wed", "thu", "fri", "sat", "sun"].forEach(function (day) {
            document.getElementById("avail_" + day).checked = false;
        });
        document.getElementById("avail_start").value = "";
        document.getElementById("avail_end").value = "";
        document.getElementById("agent_url").value = "";
    }

    function renderItems() {
        document.querySelectorAll(".baio-contact-items > .col-xl-3").forEach(function (column) {
            column.remove();
        });
        var items = getItems();
        items.forEach(function (item, index, list) {
            if (item.agents) {
                appendItemCard(item, index, "baio");
                item.agents.forEach(function (agent) {
                    appendAgentCard(agent, index);
                });
            } else if (item.form) {
                appendItemCard(item, index, "cf7");
            } else if (item.shortcode) {
                appendItemCard(item, index, "sc");
            } else if (item.integration) {
                appendItemCard(item, index, "integration", item.integration.type);
            }
            if (index === list.length - 1) {
                bindDeleteButtons();
            }
        });
    }

    function refreshAgents(itemId) {
        document.querySelector("#baio-contact-item-" + itemId + " .baio-contact-item-agents").innerHTML = "";
        var items = getItems();
        items[itemId].agents.forEach(function (agent) {
            appendAgentCard(agent, itemId);
        });
        if (items[itemId].agents.length === 0) {
            document.querySelector("#baio-contact-item-" + itemId + " .baio-contact-item-agents").innerHTML = '<div class="baio-contact-item-no-agents baio-h-dim-text"><em>No Agents</em></div>';
        }
    }

    function bindAdminEvents() {
        bindSaveButton();
        bindRangeField("border_radius", "border_radius_value");
        bindRangeField("scale", "scale_value");
        bindOffsetFields();
        bindRangeField("prompt_memo_start_delay", "prompt_memo_start_delay_value");
        bindRangeField("prompt_memo_message_delay", "prompt_memo_message_delay_value");
        bindModalReset();
        bindSampleImport();
        bindItemModalAction();
        bindDeleteButtons();
        bindAgentModalAction();
        bindAgentDelete();
        hidePreloader();
        bindIntegrationSelect();
    }

    function bindIntegrationSelect() {
        var select = document.querySelector("#item_integration");
        if (!select) {
            return;
        }
        select.addEventListener("change", function () {
            document.querySelectorAll(".baio_contact_integration_fields").forEach(function (field) {
                field.style.display = "none";
            });
            var type = select.value;
            var target = document.querySelector("#" + type + "_field");
            if (target) {
                target.style.display = "block";
            }
        });
    }

    function hidePreloader() {
        var preloader = document.querySelector(".baio-contact-preloader");
        if (preloader) {
            preloader.remove();
        }
    }

    function bindSaveButton() {
        var saveButton = document.getElementById("baio-contact-save-items");
        if (!saveButton) {
            return;
        }
        saveButton.addEventListener("click", function () {
            renderItems();
            saveItems();
        });
    }

    function bindRangeField(rangeId, valueId) {
        var range = document.getElementById(rangeId);
        var value = document.getElementById(valueId);
        if (!range || !value) {
            return;
        }
        range.addEventListener("input", function () {
            value.value = range.value;
        });
        value.addEventListener("change", function () {
            range.value = value.value;
        });
    }

    function bindOffsetFields() {
        ["x", "y"].forEach(function (axis) {
            bindRangeField("offset_" + axis, "offset_" + axis + "_value");
        });
    }

    function bindModalReset() {
        document.querySelectorAll('[data-dismiss="modal"]').forEach(function (button) {
            button.addEventListener("click", function () {
                resetModalFields();
            });
        });
    }

    function bindSampleImport() {
        var button = document.querySelector(".baio-contact-import-sample-items");
        if (!button) {
            return;
        }
        button.addEventListener("click", function () {
            Swal.fire({
                title: "Are you sure?",
                text: "You will be able to delete the items which you don't need later",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, import!"
            }).then(function (result) {
                if (result.value) {
                    var sampleItems = JSON.parse('[{"title":"WhatsApp","icon":"fab fa-whatsapp","color":"#1bd741","agents":[],"url":""},{"title":"Telegram","icon":"fab fa-telegram","color":"#0088cc","agents":[],"url":""},{"title":"Skype","icon":"fab fa-skype","color":"#01aee6","agents":[],"url":""},{"title":"Messenger","icon":"fab fa-facebook-messenger","color":"#0185ff","agents":[],"url":""},{"title":"Viber","icon":"fab fa-viber","color":"#7f51a4","agents":[],"url":""},{"title":"Email","icon":"fas fa-envelope","color":"#d80039","agents":[],"url":""}]');
                    setItems(sampleItems);
                    saveItems();
                    renderItems();
                    button.remove();
                    Swal.fire("Imported!", "Item has been successfully imported", "success");
                }
            });
        });
    }

    function bindItemModalAction() {
        var action = document.getElementById("item_modal_action");
        if (!action) {
            return;
        }
        action.addEventListener("click", function () {
            if (action.innerText.search("Add") !== -1) {
                addItem(action.dataset.type);
            } else if (action.innerText.search("Edit") !== -1) {
                editItem(action.dataset.type);
            }
        });
    }

    function readIntegrationFields(type, integration) {
        if (type === "messenger") {
            integration.page_id = document.querySelector("#messenger_page_id").value;
        } else if (type === "tawk") {
            integration.widget_id = document.querySelector("#tawk_widget_id").value;
        } else if (type === "zendesk") {
            integration.widget_id = document.querySelector("#zendesk_widget_id").value;
        } else if (type === "crisp") {
            integration.widget_id = document.querySelector("#crisp_widget_id").value;
        } else if (type === "tidio") {
            integration.widget_id = document.querySelector("#tidio_widget_id").value;
        } else if (type === "jivochat") {
            integration.widget_id = document.querySelector("#jivochat_widget_id").value;
        } else if (type === "paldesk") {
            integration.widget_id = document.querySelector("#paldesk_widget_id").value;
        } else if (type === "board") {
            integration.embed_code = btoa(document.querySelector("#board_embed_code").value);
        }
    }

    function addItem(type) {
        if (document.getElementById("item_title").value === "") {
            Swal.fire("Incomplete Fields!", "Item Title cannot be blank", "error");
            return;
        }
        var items = getItems();
        var item = {
            title: document.getElementById("item_title").value,
            icon: document.querySelector("input[name=item_icon]").value,
            color: document.getElementById("item_color").value
        };
        if (item.icon === "" || item.icon === "empty") {
            item.icon = "fas fa-stop";
        }
        if (type === "baio") {
            item.agents = [];
            item.url = encodeAmpersand(document.getElementById("item_url").value);
        } else if (type === "cf7") {
            item.form = document.getElementById("item_form").value;
        } else if (type === "sc") {
            item.shortcode = document.getElementById("item_shortcode").value;
        } else if (type === "integration") {
            item.integration = {
                type: document.querySelector("#item_integration").value
            };
            readIntegrationFields(item.integration.type, item.integration);
        }
        items.push(item);
        appendItemCard(item, items.length - 1, type);
        setItems(items);
        saveItems();
        resetModalFields();
        bindDeleteButtons();
        document.querySelector('.show [data-dismiss="modal"]').click();
        Swal.fire({
            title: "Success",
            text: "New Item has been added successfully.",
            type: "success",
            showConfirmButton: false,
            timer: 2000
        });
    }

    function appendItemCard(item, index, type) {
        var column = document.createElement("div");
        var footer = "";
        if (type === "baio") {
            footer = '<div class="baio-contact-item-footer"><div class="baio-contact-item-agents"><div class="baio-contact-item-no-agents baio-h-dim-text"><em>No Agents</em></div></div><div class="baio-contact-item-actions"><div class="baio-contact-item-action baio-contact-agent-add aio-h-spin-hover" data-id="' + index + '"><div class="baio-contact-item-action-icon"><i class="fas fa-plus-circle"></i></div><div class="baio-contact-item-action-name">Add Agent</div></div></div></div>';
        } else if (type === "cf7" || type === "sc" || type === "integration") {
            footer = '<div class="baio-contact-item-footer baio-contact-item-' + type + '"><div class="baio-contact-item-' + type + '-logo"></div></div>';
        }
        column.classList.add("col-xl-3", "col-lg-4", "col-md-6");
        column.id = "baio-contact-item-" + index;
        if (type === "integration") {
            column.innerHTML = '<div class="baio-contact-item"><div class="baio-contact-item-header"><div class="baio-contact-item-text"><div class="baio-contact-item-icon"><img src="' + BAIO_CONTACT_PLUGIN_URL + "/admin/images/" + item.integration.type + '-logo.png" alt="live-integration-logo"></div><div class="baio-contact-item-title">' + item.title + '</div></div><div class="baio-contact-item-actions"><div class="baio-contact-item-action baio-contact-item-action-edit text-success hvr-bob" data-type="' + type + '" data-id="' + index + '"><i class="fas fa-edit"></i></div><div class="baio-contact-item-action baio-contact-item-action-delete text-danger hvr-bob" data-id="' + index + '"><i class="fas fa-trash"></i></div></div></div>' + footer + "</div>";
        } else {
            column.innerHTML = '<div class="baio-contact-item"><div class="baio-contact-item-header"><div class="baio-contact-item-text"><div class="baio-contact-item-icon" style="color: ' + item.color + '"><i class="' + item.icon + '"></i></div><div class="baio-contact-item-title">' + item.title + '</div></div><div class="baio-contact-item-actions"><div class="baio-contact-item-action baio-contact-item-action-edit text-success hvr-bob" data-type="' + type + '" data-id="' + index + '"><i class="fas fa-edit"></i></div><div class="baio-contact-item-action baio-contact-item-action-delete text-danger hvr-bob" data-id="' + index + '"><i class="fas fa-trash"></i></div></div></div>' + footer + "</div>";
        }
        document.querySelector(".baio-contact-items").insertBefore(column, document.querySelector(".baio-contact-item-add").parentElement);
    }

    function editItem(type) {
        if (document.getElementById("item_title").value === "") {
            Swal.fire("Incomplete Fields!", "Item Title cannot be blank", "error");
            return;
        }
        var items = getItems();
        var index = document.getElementById("item_modal_action").dataset.id;
        items[index].title = document.getElementById("item_title").value;
        items[index].icon = document.querySelector("input[name=item_icon]").value;
        items[index].color = document.getElementById("item_color").value;
        if (type === "baio") {
            items[index].url = encodeAmpersand(document.getElementById("item_url").value);
        } else if (type === "cf7") {
            items[index].form = document.getElementById("item_form").value;
        } else if (type === "sc") {
            items[index].shortcode = document.getElementById("item_shortcode").value;
        } else if (type === "integration") {
            readIntegrationFields(items[index].integration.type, items[index].integration);
        }
        if (items[index].icon === "" || items[index].icon === "empty") {
            items[index].icon = "fas fa-stop";
        }
        updateItemCard(items[index], index);
        setItems(items);
        saveItems();
        resetModalFields();
        document.querySelector('.show [data-dismiss="modal"]').click();
        Swal.fire({
            title: "Success",
            text: "Item has been edited successfully.",
            type: "success",
            showConfirmButton: false,
            timer: 2000
        });
    }

    function updateItemCard(item, index) {
        var card = document.getElementById("baio-contact-item-" + index);
        card.querySelector(".baio-contact-item-icon").style.color = item.color;
        if (card.querySelector(".baio-contact-item-icon i")) {
            card.querySelector(".baio-contact-item-icon i").className = item.icon;
        }
        card.querySelector(".baio-contact-item-title").innerHTML = item.title;
    }

    function bindDeleteButtons() {
        document.querySelectorAll(".baio-contact-item-action-delete").forEach(function (button) {
            button.addEventListener("click", function () {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then(function (result) {
                    if (result.value) {
                        var items = JSON.parse(document.getElementById("baio-contact-items").innerHTML);
                        items.splice(button.dataset.id, 1);
                        document.getElementById("baio-contact-item-" + button.dataset.id).remove();
                        document.getElementById("baio-contact-items").innerHTML = JSON.stringify(items);
                        saveItems();
                        renderItems();
                        Swal.fire({
                            title: "Success",
                            text: "Item has been deleted successfully.",
                            type: "success",
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                });
            });
        });
    }

    function bindAgentModalAction() {
        var action = document.getElementById("agent_modal_action");
        if (!action) {
            return;
        }
        action.addEventListener("click", function () {
            if (action.innerText.search("Add") !== -1) {
                saveAgent();
            } else if (action.innerText.search("Edit") !== -1) {
                saveAgent(action.dataset.id);
            }
        });
    }

    function saveAgent(agentId) {
        if (document.getElementById("agent_name").value === "" || document.getElementById("agent_url").value === "") {
            Swal.fire("Incomplete Fields!", "Agent Name and URL cannot be blank", "error");
            return;
        }
        var days = [];
        document.querySelectorAll("[name=availability]").forEach(function (checkbox) {
            if (checkbox.checked) {
                days.push(checkbox.value);
            }
        });
        var items = getItems();
        var itemId = document.getElementById("agent_item_id").value;
        var agent = {
            name: document.getElementById("agent_name").value,
            avatar: document.getElementById("agent_avatar_preview").src,
            avatar_id: document.getElementById("agent_avatar_id").value,
            availability: {
                days: days,
                start: document.getElementById("avail_start").value,
                end: document.getElementById("avail_end").value,
                timezone: document.getElementById("avail_timezone").value
            },
            url: encodeAmpersand(document.getElementById("agent_url").value)
        };
        if (agent.avatar === "") {
            agent.avatar = "https://aio.thehp.in/avatar.png";
        }
        if (agentId) {
            items[itemId].agents[agentId] = agent;
            updateAgentCard(agent, agentId, itemId);
        } else {
            items[itemId].agents.push(agent);
            appendAgentCard(agent, itemId);
        }
        setItems(items);
        saveItems();
        resetModalFields();
        document.querySelector('#addEditAgent [data-dismiss="modal"]').click();
        Swal.fire({
            title: "Success",
            text: "Agent has been " + (agentId ? "edited" : "added") + " successfully.",
            type: "success",
            showConfirmButton: false,
            timer: 2000
        });
    }

    function appendAgentCard(agent, itemId) {
        var index = document.querySelectorAll("#baio-contact-item-" + itemId + " .baio-contact-item-agent").length;
        var html = '<div class="baio-contact-item-agent" id="baio-contact-item-agent-' + index + '" data-item-id="' + itemId + '" data-id="' + index + '"><div class="baio-contact-item-agent-avatar"><img src="' + agent.avatar + '" width="30px" height="30px" alt="' + agent.name + '"></div><div class="baio-contact-item-agent-name">' + agent.name + "</div></div>";
        var container = document.querySelector("#baio-contact-item-" + itemId + " .baio-contact-item-agents");
        if (container.querySelector(".baio-contact-item-no-agents")) {
            container.innerHTML = html;
        } else {
            container.innerHTML = container.innerHTML + html;
        }
    }

    function updateAgentCard(agent, agentId, itemId) {
        var card = document.querySelector("#baio-contact-item-" + itemId + " #baio-contact-item-agent-" + agentId);
        card.querySelector("img").src = agent.avatar;
        card.querySelector("img").alt = agent.name;
        card.querySelector(".baio-contact-item-agent-name").innerText = agent.name;
    }

    function bindAgentDelete() {
        var button = document.querySelector(".baio-contact-agent-delete");
        if (!button) {
            return;
        }
        button.addEventListener("click", function () {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then(function (result) {
                if (result.value) {
                    var items = JSON.parse(document.getElementById("baio-contact-items").innerHTML);
                    items[button.dataset.itemId].agents.splice(button.dataset.id, 1);
                    document.querySelector("#baio-contact-item-" + button.dataset.itemId + " #baio-contact-item-agent-" + button.dataset.id).remove();
                    document.getElementById("baio-contact-items").innerHTML = JSON.stringify(items);
                    saveItems();
                    refreshAgents(button.dataset.itemId);
                    document.querySelector('#addEditAgent [data-dismiss="modal"]').click();
                    Swal.fire({
                        title: "Success",
                        text: "Agent has been deleted successfully.",
                        type: "success",
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        });
    }

    async function postAjax(action, data) {
        if (!action) {
            return;
        }
        var body = new URLSearchParams();
        body.set("action", action);
        body.set("data", data || "");
        body.set("nonce", ajax_object.nonce);
        try {
            var response = await fetch(ajax_object.ajax_url, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: body.toString()
            });
            if (response.status !== 200) {
                showSaveError();
            }
        } catch (error) {
            showSaveError();
        }
    }

    function showSaveError() {
        Swal.fire({
            title: "Oops...",
            text: "We couldn't save your last action. Please refresh page to continue",
            type: "error",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Refresh"
        }).then(function (result) {
            if (result.value) {
                location.reload();
            }
        });
    }

    function encodeAmpersand(value) {
        return value.replaceAll("&", "%26");
    }

    document.addEventListener("DOMContentLoaded", function () {
        highlightActiveMenu();
        bindAdminEvents();
        selectLocalTimezone();
        initExport();
        initZendeskCodeParser();
        initCrispCodeParser();
        initJivochatCodeParser();
        initPromptMemoFields();
    });
})();
