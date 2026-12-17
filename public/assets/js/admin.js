"use strict";

/* Thao tác quản trị */
document
  .querySelectorAll(".dismiss-notice")
  .forEach((button) => button.addEventListener("click", () => button.closest(".notice").remove()));
const accountMenu = document.querySelector(".admin-account");
const sidebar = document.getElementById("sidebar");
const menuButton = document.querySelector(".mobile-menu");
const sidebarBackdrop = document.querySelector(".sidebar-backdrop");
const adminShell = document.getElementById("admin-shell");
const mobileSidebar = window.matchMedia("(max-width: 900px)");
let menuReturnFocus = null;
function setSidebar(open) {
  if (!sidebar) return;
  const expanded = open && mobileSidebar.matches;
  sidebar.classList.toggle("is-open", expanded);
  menuButton.setAttribute("aria-expanded", String(expanded));
  menuButton.setAttribute("aria-label", expanded ? "Đóng menu quản trị" : "Mở menu quản trị");
  sidebarBackdrop.hidden = !expanded;
  adminShell.inert = expanded;
  sidebar.inert = mobileSidebar.matches && !expanded;
  document.body.classList.toggle("drawer-open", expanded);
  if (expanded) {
    menuReturnFocus = document.activeElement;
    sidebar.querySelector(".sidebar-close").focus();
  } else if (menuReturnFocus) {
    if (mobileSidebar.matches) menuReturnFocus.focus();
    menuReturnFocus = null;
  }
}
menuButton?.addEventListener("click", () => setSidebar(!sidebar.classList.contains("is-open")));
sidebar?.querySelector(".sidebar-close").addEventListener("click", () => setSidebar(false));
sidebarBackdrop?.addEventListener("click", () => setSidebar(false));
mobileSidebar.addEventListener("change", () => setSidebar(false));
setSidebar(false);
document.addEventListener("keydown", (event) => {
  if (!sidebar?.classList.contains("is-open")) return;
  if (event.key === "Escape") {
    event.preventDefault();
    setSidebar(false);
  }
  if (event.key === "Tab") {
    const controls = [...sidebar.querySelectorAll("a[href], button:not([disabled])")];
    const first = controls[0],
      last = controls[controls.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }
});
document.addEventListener("click", (event) => {
  if (accountMenu?.open && !accountMenu.contains(event.target)) accountMenu.open = false;
});
document.addEventListener("keydown", (event) => {
  if (
    event.key === "/" &&
    !event.ctrlKey &&
    !event.metaKey &&
    !event.altKey &&
    !document.activeElement.isContentEditable &&
    !document.querySelector("dialog[open]") &&
    !["INPUT", "TEXTAREA", "SELECT"].includes(document.activeElement.tagName)
  ) {
    const search = document.querySelector('.global-search input[name="q"], .filter-form input[name="q"], #member-search');
    if (search) {
      event.preventDefault();
      search.focus();
    }
  }
  if (event.key === "Escape" && accountMenu?.open) {
    accountMenu.open = false;
    accountMenu.querySelector("summary").focus();
  }
});

// Connect server-rendered validation messages to their existing fields.
document.querySelectorAll(".field-error").forEach((error, index) => {
  if (!error.textContent.trim()) return;
  error.id ||= `field-error-${index}`;
  const previous = error.previousElementSibling;
  const fields =
    error.closest(".image-upload-area")?.querySelectorAll('input[type="file"]') ||
    (previous?.matches("input, select, textarea")
      ? [previous]
      : previous?.querySelectorAll('input:not([type="hidden"]), select, textarea') || []);
  fields.forEach((field) => {
    field.setAttribute("aria-invalid", "true");
    field.setAttribute(
      "aria-describedby",
      [field.getAttribute("aria-describedby"), error.id].filter(Boolean).join(" "),
    );
  });
});

const confirmDialog = document.getElementById("confirm-dialog");
let pendingForm = null;
document.querySelectorAll("form[data-confirm]").forEach((form) =>
  form.addEventListener("submit", (event) => {
    if (form.dataset.confirmed === "true") return;
    if (!confirmDialog?.showModal) {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
      return;
    }
    event.preventDefault();
    pendingForm = form;
    document.getElementById("confirm-message").textContent = form.dataset.confirm;
    confirmDialog.returnValue = "";
    confirmDialog.showModal();
  }),
);
confirmDialog?.addEventListener("close", () => {
  if (confirmDialog.returnValue === "confirm" && pendingForm) {
    pendingForm.dataset.confirmed = "true";
    pendingForm.requestSubmit();
  }
  pendingForm = null;
});

const addAttribute = document.getElementById("add-attribute");
function updateAttributeLimit() {
  if (addAttribute)
    addAttribute.disabled = document.getElementById("attribute-rows").children.length >= 20;
}
updateAttributeLimit();
addAttribute?.addEventListener("click", () => {
  const rows = document.getElementById("attribute-rows");
  if (rows.children.length >= 20) return;
  const row = rows.firstElementChild.cloneNode(true);
  row.querySelectorAll("input").forEach((input) => {
    input.value = "";
    input.removeAttribute("aria-invalid");
    input.removeAttribute("aria-describedby");
  });
  rows.append(row);
  row.querySelector("input").focus();
  updateAttributeLimit();
});
document.getElementById("attribute-rows")?.addEventListener("click", (event) => {
  const button = event.target.closest(".remove-attribute");
  if (!button) return;
  const row = button.closest(".attribute-row");
  if (row.parentElement.children.length === 1)
    row.querySelectorAll("input").forEach((input) => (input.value = ""));
  else {
    const next = row.nextElementSibling || row.previousElementSibling;
    row.remove();
    next.querySelector("input").focus();
  }
  updateAttributeLimit();
});
let objectURL = null;
const imagePreview = document.getElementById("image-preview");
const originalImage = imagePreview?.getAttribute("src");
const uploadFeedback = document.getElementById("upload-feedback");
document.getElementById("image-input")?.addEventListener("change", (event) => {
  const file = event.target.files[0];
  if (objectURL) {
    URL.revokeObjectURL(objectURL);
    objectURL = null;
  }
  if (!file) {
    imagePreview.src = originalImage;
    if (uploadFeedback)
      uploadFeedback.textContent = "Giữ nguyên ảnh hiện tại nếu bạn không chọn ảnh mới.";
    return;
  }
  if (
    file.size > 2 * 1024 * 1024 ||
    !["image/jpeg", "image/png", "image/webp"].includes(file.type)
  ) {
    if (uploadFeedback)
      uploadFeedback.textContent = "Ảnh chưa hợp lệ. Chọn JPG, PNG hoặc WebP tối đa 2 MB.";
    event.target.setAttribute("aria-invalid", "true");
    event.target.value = "";
    imagePreview.src = originalImage;
    return;
  }
  event.target.removeAttribute("aria-invalid");
  objectURL = URL.createObjectURL(file);
  imagePreview.src = objectURL;
  if (uploadFeedback)
    uploadFeedback.textContent = `${file.name} · ${Math.ceil(file.size / 1024)} KB. Ảnh sẽ được lưu khi bạn lưu sản phẩm.`;
});
const stockDialog = document.getElementById("stock-dialog");
const stockForm = document.getElementById("stock-update-form");
const stockFeedback = document.getElementById("stock-feedback");
const formatQuantity = (value) => Number(value).toLocaleString("vi-VN");

const showInventoryNotice = (type, message) => {
  let notice = document.getElementById("inventory-ajax-notice");
  if (!notice) {
    notice = document.createElement("div");
    notice.id = "inventory-ajax-notice";
    notice.setAttribute("role", "status");
    notice.setAttribute("aria-live", "polite");
    document.querySelector(".inventory-summary")?.before(notice);
  }
  notice.className = `notice ${type}`;
  notice.textContent = message;
};

const readSummaryNumber = (key) => {
  const element = document.querySelector(`[data-inventory-summary="${key}"]`);
  return Number(element?.textContent.replace(/\D/g, "") || 0);
};

const updateSummaryNumber = (key, value) => {
  const element = document.querySelector(`[data-inventory-summary="${key}"]`);
  if (element) element.textContent = formatQuantity(Math.max(0, value));
};

document.querySelectorAll(".stock-open").forEach((button) => {
  button.addEventListener("click", () => {
    document.getElementById("stock-product-id").value = button.dataset.id;
    document.getElementById("stock-product-name").textContent = button.dataset.name;
    document.getElementById("stock-current").textContent = formatQuantity(button.dataset.quantity);
    document.getElementById("stock-mode").value = "add";
    document.getElementById("stock-amount").value = "";
    document.getElementById("stock-amount").min = "1";
    stockFeedback.textContent = "Kiểm tra số lượng trước khi xác nhận.";
    stockFeedback.className = "field-hint";
    stockDialog.showModal();
  });
});

/*
 * preventDefault giữ trang không reload; FormData mang action, CSRF, product_id,
 * mode và amount tới PHP. Chỉ JSON success=true mới được phép sửa DOM.
 */
let stockSubmitting = false;
stockForm?.addEventListener("submit", async (event) => {
  event.preventDefault();
  if (stockSubmitting || !stockForm.reportValidity()) return;

  const submitButton = stockForm.querySelector("[data-stock-submit]");
  stockSubmitting = true;
  submitButton.disabled = true;
  stockForm.setAttribute("aria-busy", "true");
  stockFeedback.textContent = "Đang cập nhật tồn kho…";
  stockFeedback.className = "field-hint";

  try {
    // Dùng getAttribute để tránh input name="action" che thuộc tính form.action.
    const endpoint = stockForm.getAttribute("action") || "index.php";
    const response = await fetch(endpoint, {
      method: "POST",
      body: new FormData(stockForm),
      credentials: "same-origin",
      headers: {
        Accept: "application/json",
        "X-Requested-With": "XMLHttpRequest",
      },
    });

    let payload;
    try {
      payload = await response.json();
    } catch {
      throw new Error("Máy chủ trả về dữ liệu không hợp lệ.");
    }
    if (!response.ok || payload.success !== true) {
      throw new Error(payload.message || "Chưa cập nhật được tồn kho.");
    }

    const productId = String(payload.product_id);
    const newQuantity = Number(payload.new_quantity);
    const oldQuantity = Number(payload.old_quantity);
    if (
      !/^\d+$/.test(productId) ||
      !Number.isInteger(newQuantity) ||
      newQuantity < 0 ||
      !Number.isInteger(oldQuantity) ||
      !["in", "low", "out"].includes(payload.stock_class) ||
      typeof payload.stock_label !== "string"
    ) {
      throw new Error("Dữ liệu tồn kho trả về không hợp lệ.");
    }

    const row = document.querySelector(`[data-stock-row="${productId}"]`);
    const quantityElement = row?.querySelector("[data-stock-quantity]");
    const statusElement = row?.querySelector("[data-stock-status]");
    const openButton = row?.querySelector(".stock-open");
    if (!row || !quantityElement || !statusElement || !openButton) {
      throw new Error("Không tìm thấy sản phẩm cần cập nhật trên giao diện.");
    }

    quantityElement.textContent = formatQuantity(newQuantity);
    statusElement.classList.remove("in", "low", "out");
    statusElement.classList.add(payload.stock_class);
    statusElement.textContent = payload.stock_label;
    openButton.dataset.quantity = String(newQuantity);

    updateSummaryNumber("units", readSummaryNumber("units") + newQuantity - oldQuantity);
    if (payload.old_stock_class !== payload.stock_class) {
      if (["low", "out"].includes(payload.old_stock_class)) {
        updateSummaryNumber(
          payload.old_stock_class,
          readSummaryNumber(payload.old_stock_class) - 1,
        );
      }
      if (["low", "out"].includes(payload.stock_class)) {
        updateSummaryNumber(payload.stock_class, readSummaryNumber(payload.stock_class) + 1);
      }
    }

    document.getElementById("stock-current").textContent = formatQuantity(newQuantity);
    showInventoryNotice("success", payload.message);
    stockDialog.close();
  } catch (error) {
    const message =
      error instanceof TypeError
        ? "Lỗi mạng. Vui lòng kiểm tra kết nối và thử lại."
        : error instanceof Error
          ? error.message
          : "Chưa cập nhật được tồn kho.";
    stockFeedback.textContent = message;
    stockFeedback.className = "field-hint error";
    showInventoryNotice("error", message);
  } finally {
    stockSubmitting = false;
    submitButton.disabled = false;
    stockForm.removeAttribute("aria-busy");
  }
});

document.getElementById("stock-mode")?.addEventListener("change", (event) => {
  document.getElementById("stock-amount").min = event.target.value === "set" ? "0" : "1";
});
document
  .querySelectorAll(".close-dialog")
  .forEach((button) => button.addEventListener("click", () => button.closest("dialog").close()));
;

/* Bộ lọc và biểu đồ */
document.querySelectorAll("[data-period-form]").forEach((form) => {
  // JS chỉ đổi lựa chọn chờ; form GET/Áp dụng mới tải thống kê PHP.
  const input = form.querySelector('[name="date"]');
  const radios = [...form.querySelectorAll('[name="period"]')];
  const navigation = form.querySelector(".period-navigation");
  const label = form.querySelector('label[for="dashboard-date"]');
  let mode = radios.find((radio) => radio.checked).value;
  let anchor = new Date(`${form.dataset.anchor}T00:00:00Z`);
  const pad = (value) => String(value).padStart(2, "0");
  function calendar(year, month, day) {
    const last = new Date(Date.UTC(year, month + 1, 0)).getUTCDate();
    return new Date(Date.UTC(year, month, Math.min(day, last)));
  }
  function read() {
    if (!input.checkValidity() || !input.value) return;
    const parts = input.value.split("-").map(Number);
    anchor = calendar(
      parts[0],
      mode === "year" ? anchor.getUTCMonth() : parts[1] - 1,
      mode === "year" || mode === "month" ? anchor.getUTCDate() : parts[2],
    );
  }
  function render() {
    const year = anchor.getUTCFullYear();
    const month = pad(anchor.getUTCMonth() + 1);
    input.type = mode === "year" ? "number" : mode === "month" ? "month" : "date";
    input.min = mode === "year" ? "1001" : mode === "month" ? "1001-01" : "1001-01-01";
    input.max = mode === "year" ? "9998" : mode === "month" ? "9998-12" : "9998-12-31";
    input.value =
      mode === "year"
        ? String(year)
        : mode === "month"
          ? `${year}-${month}`
          : `${year}-${month}-${pad(anchor.getUTCDate())}`;
    label.textContent = {
      day: "Chọn ngày",
      week: "Ngày thuộc tuần",
      month: "Chọn tháng",
      year: "Chọn năm",
    }[mode];
  }
  radios.forEach((radio) =>
    radio.addEventListener("change", () => {
      if (!radio.checked) return;
      read();
      mode = radio.value;
      render();
    }),
  );
  navigation.querySelectorAll("[data-period-shift]").forEach((button) =>
    button.addEventListener("click", () => {
      read();
      if (button.dataset.periodShift === "now") {
        anchor = new Date(`${form.dataset.today}T00:00:00Z`);
      } else {
        const delta = Number(button.dataset.periodShift);
        const candidate =
          mode === "year"
            ? calendar(anchor.getUTCFullYear() + delta, anchor.getUTCMonth(), anchor.getUTCDate())
            : mode === "month"
              ? calendar(anchor.getUTCFullYear(), anchor.getUTCMonth() + delta, anchor.getUTCDate())
              : new Date(anchor.getTime() + delta * (mode === "week" ? 7 : 1) * 86400000);
        if (candidate.getUTCFullYear() >= 1001 && candidate.getUTCFullYear() <= 9998)
          anchor = candidate;
      }
      render();
    }),
  );
  render();
  navigation.hidden = false;
  // Native GET submit is the only operation that applies the draft selection.
});

document.querySelectorAll("[data-trend-chart]").forEach((chart) => {
  const svg = chart.querySelector("svg");
  const points = [...chart.querySelectorAll(".trend-point")];
  const tooltip = chart.querySelector(".trend-tooltip");
  const values = points.map((point) => Number(point.dataset.value));
  const maximum = Math.max(1, ...values);
  // Integer grid steps keep count labels meaningful even with a single product.
  const step = Math.max(1, Math.ceil(maximum / 4));
  const scaleMax = step * 4;
  let positions = [];
  function hide() {
    tooltip.setAttribute("hidden", "");
  }
  function show(point) {
    const index = points.indexOf(point);
    if (!positions[index]) return;
    tooltip.querySelector("[data-tooltip-label]").textContent = point.dataset.full;
    tooltip.querySelector("[data-tooltip-value]").textContent = `${point.dataset.value} sản phẩm`;
    tooltip.removeAttribute("hidden");
    const [x, y] = positions[index];
    const tooltipX = Math.max(4, Math.min(chart.clientWidth - 154, x - 75));
    const tooltipY = Math.max(0, y - 66);
    tooltip.setAttribute("transform", `translate(${tooltipX} ${tooltipY})`);
  }
  function draw() {
    const width = Math.max(240, chart.clientWidth);
    const left = Math.max(38, String(scaleMax).length * 7 + 12);
    const right = width - 18;
    const top = 24;
    const bottom = 218;
    svg.setAttribute("viewBox", `0 0 ${width} 258`);
    positions = values.map((value, i) => [
      left + (i * (right - left)) / Math.max(1, values.length - 1),
      bottom - (value / scaleMax) * (bottom - top),
    ]);
    const line = positions.map((point) => point.join(",")).join(" ");
    svg.querySelector(".trend-line").setAttribute("points", line);
    svg
      .querySelector(".trend-area")
      .setAttribute("points", `${left},${bottom} ${line} ${right},${bottom}`);
    svg.querySelectorAll("[data-grid]").forEach((line) => {
      const y = top + (Number(line.dataset.grid) * (bottom - top)) / 4;
      line.setAttribute("x1", left);
      line.setAttribute("x2", right);
      line.setAttribute("y1", y);
      line.setAttribute("y2", y);
    });
    svg.querySelectorAll("[data-y-label]").forEach((label) => {
      const index = Number(label.dataset.yLabel);
      label.textContent = String(step * (4 - index));
      label.setAttribute("x", left - 10);
      label.setAttribute("y", top + (index * (bottom - top)) / 4 + 4);
    });
    points.forEach((point, i) =>
      point.querySelectorAll("circle").forEach((circle) => {
        circle.setAttribute("cx", positions[i][0]);
        circle.setAttribute("cy", positions[i][1]);
      }),
    );
    svg.querySelectorAll("[data-label-index]").forEach((label) => label.remove());
    const xLabels = svg.querySelector(".trend-x-labels");
    const interval = Math.max(1, Math.ceil((points.length - 1) / (width < 450 ? 4 : 6)));
    points.forEach((point, i) => {
      if (i % interval !== 0 && i !== points.length - 1) return;
      // Avoid nearly overlapping final two labels.
      if (i !== points.length - 1 && points.length - 1 - i < interval * 0.65) return;
      const label = document.createElementNS("http://www.w3.org/2000/svg", "text");
      label.textContent = point.dataset.label;
      label.setAttribute("x", positions[i][0]);
      label.setAttribute("y", "246");
      label.setAttribute("text-anchor", "middle");
      label.dataset.labelIndex = String(i);
      xLabels.append(label);
    });
    hide();
  }
  points.forEach((point, index) => {
    point.addEventListener("mouseenter", () => show(point));
    point.addEventListener("focus", () => show(point));
    point.addEventListener("click", () => show(point));
    point.addEventListener("mouseleave", hide);
    point.addEventListener("blur", hide);
    point.addEventListener("keydown", (event) => {
      if (event.key === "Escape") hide();
      if (event.key === "ArrowRight" || event.key === "ArrowLeft") {
        event.preventDefault();
        points[
          Math.max(0, Math.min(points.length - 1, index + (event.key === "ArrowRight" ? 1 : -1)))
        ].focus();
      }
    });
  });
  draw();
  if ("ResizeObserver" in window) new ResizeObserver(draw).observe(chart);
  else window.addEventListener("resize", draw);
});
;

/* Tài khoản và bảng dữ liệu */
const memberQuery = document.querySelector("#member-search");
if (memberQuery) {
  const memberFilter = document.querySelector("#member-filter");
  const rows = [...document.querySelectorAll(".member-list tbody tr[data-role]")];
  const normalizeName = value => value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g,"").replaceAll("đ","d");
  const updateMembers = () => {
    const term = normalizeName(memberQuery.value.trim());
    const filter = memberFilter.value;
    for (const row of rows) {
      const match = !filter || filter === row.dataset.role || filter === row.dataset.state;
      row.hidden = !match || !normalizeName(row.cells[0].textContent).includes(term);
    }
    document.querySelector("#member-empty").hidden = rows.some(row => !row.hidden);
  };
  memberQuery.addEventListener("input", updateMembers);
  memberFilter.addEventListener("change", updateMembers);
  updateMembers();
}
document.querySelectorAll(".admin-page .data-table").forEach(table => {
  const headings = [...table.querySelectorAll("thead th")].map(th => th.textContent.trim());
  table.querySelectorAll("tbody tr").forEach(row => {
    [...row.cells].forEach((cell,i) => {
      if(i && i < headings.length-1 && cell.colSpan === 1)cell.dataset.label = headings[i];
    });
  });
});
document.querySelectorAll(".row-actions [aria-label]").forEach(button => {
  button.title = button.getAttribute("aria-label");
});
document.querySelectorAll("details input, details select").forEach(input => {
  input.addEventListener("invalid", () => {input.closest("details").open = true});
});
