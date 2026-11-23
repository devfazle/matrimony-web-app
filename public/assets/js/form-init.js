/*
========================================================================
   BOOTSTRAP 5 ADMIN TEMPLATE - SPARK ADMIN
   FORMS & COMPONENTS INITIALIZATION SCRIPT
   Developed with premium UI/UX standards
   form-init.js — Initializes Flatpickr date pickers, form validation,
   Quill rich text editor, and other interactive form components.

   Template Name: Spark Admin
   Version: 1.0
   Author: Spark Admin Team
   Email: hello.sparkadmin@gmail.com
   URL: https://sparkadmin.web.id
========================================================================
*/

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    // 1. Initialize Lucide Icons if available
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }

    // 2. Flatpickr Date & Time Pickers Initialization
    if (typeof flatpickr !== "undefined") {
        const flatpickrBasic = document.getElementById("flatpickr-basic");
        if (flatpickrBasic) {
            flatpickr(flatpickrBasic, {
                dateFormat: "Y-m-d",
                defaultDate: "2026-07-28"
            });
        }

        const flatpickrDateTime = document.getElementById("flatpickr-datetime");
        if (flatpickrDateTime) {
            flatpickr(flatpickrDateTime, {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                defaultDate: "2026-07-28 14:30"
            });
        }

        const flatpickrRange = document.getElementById("flatpickr-range");
        if (flatpickrRange) {
            flatpickr(flatpickrRange, {
                mode: "range",
                dateFormat: "Y-m-d",
                defaultDate: ["2026-07-01", "2026-07-28"]
            });
        }
    }

    // 3. Custom Range Sliders Value Output Binding
    const range1 = document.getElementById("range1");
    const range1Val = document.getElementById("range1-val");
    if (range1 && range1Val) {
        range1.addEventListener("input", function () {
            range1Val.textContent = this.value + " GB";
        });
    }

    const range2 = document.getElementById("range2");
    const range2Val = document.getElementById("range2-val");
    if (range2 && range2Val) {
        range2.addEventListener("input", function () {
            range2Val.textContent = "$" + Number(this.value).toLocaleString();
        });
    }

    // 4. Client-side Form Validation Handler
    const demoValidationForm = document.getElementById("demoValidationForm");
    if (demoValidationForm) {
        demoValidationForm.addEventListener("submit", function (event) {
            if (!demoValidationForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                event.preventDefault();
                alert("Form submitted successfully!");
            }
            demoValidationForm.classList.add("was-validated");
        }, false);
    }

    // 5. Password Strength Meter Evaluator
    const passInput = document.getElementById("passInput");
    const passFill = document.getElementById("passStrengthFill");
    const passText = document.getElementById("passStrengthText");

    if (passInput && passFill && passText) {
        passInput.addEventListener("input", function () {
            const val = passInput.value;
            let score = 0;

            if (val.length >= 6) score += 25;
            if (/[A-Z]/.test(val)) score += 25;
            if (/[0-9]/.test(val)) score += 25;
            if (/[^A-Za-z0-9]/.test(val)) score += 25;

            passFill.style.width = score + "%";

            if (score === 0) {
                passFill.style.backgroundColor = "#E2E8E4";
                passText.textContent = "Too short";
                passText.style.color = "#6C7E75";
            } else if (score <= 25) {
                passFill.style.backgroundColor = "#EF4444";
                passText.textContent = "Weak";
                passText.style.color = "#EF4444";
            } else if (score <= 75) {
                passFill.style.backgroundColor = "#F59E0B";
                passText.textContent = "Medium";
                passText.style.color = "#F59E0B";
            } else {
                passFill.style.backgroundColor = "#10B981";
                passText.textContent = "Strong";
                passText.style.color = "#10B981";
            }
        });
    }

    // 6. Quill JS Rich Text Editor Initialization
    if (typeof Quill !== "undefined") {
        const quillSnowElem = document.getElementById("quill-snow-editor");
        let quillSnow = null;

        if (quillSnowElem) {
            quillSnow = new Quill("#quill-snow-editor", {
                theme: "snow",
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ["bold", "italic", "underline", "strike"],
                        [{ list: "ordered" }, { list: "bullet" }],
                        ["blockquote", "code-block"],
                        ["link", "image"],
                        [{ color: [] }, { background: [] }],
                        ["clean"]
                    ]
                }
            });

            // Live HTML Output Preview Handler
            const htmlOutput = document.getElementById("html-output-preview");
            const updateHTMLOutput = function () {
                if (htmlOutput && quillSnow) {
                    htmlOutput.textContent = quillSnow.root.innerHTML;
                }
            };

            quillSnow.on("text-change", updateHTMLOutput);
            updateHTMLOutput();

            // Clear Button Handler
            const btnClear = document.getElementById("btn-clear-snow");
            if (btnClear) {
                btnClear.addEventListener("click", function () {
                    quillSnow.setContents([]);
                });
            }
        }

        const quillBubbleElem = document.getElementById("quill-bubble-editor");
        if (quillBubbleElem) {
            new Quill("#quill-bubble-editor", {
                theme: "bubble"
            });
        }
    }

    // 7. Drag and Drop File Upload Zone Handler
    const dropzoneBox = document.getElementById("dropzoneBox");
    const dropzoneInput = document.getElementById("dropzoneInput");
    const filePreviewList = document.getElementById("filePreviewList");

    const handleFiles = function (files) {
        if (!filePreviewList) return;
        Array.from(files).forEach(function (file) {
            const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
            const card = document.createElement("div");
            card.className = "file-preview-card";
            card.innerHTML = `
                <div class="file-preview-icon">
                    <i class="bi bi-file-earmark"></i>
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-main text-truncate fs-13">${file.name}</span>
                        <span class="text-muted-green fs-12">${sizeMB} MB</span>
                    </div>
                    <div class="progress progress-xs">
                        <div class="progress-bar bg-forest w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2 remove-file-btn"><i class="bi bi-trash"></i></button>
            `;
            filePreviewList.appendChild(card);

            card.querySelector(".remove-file-btn").addEventListener("click", function () {
                card.remove();
            });
        });
    };

    if (dropzoneBox && dropzoneInput) {
        dropzoneBox.addEventListener("click", function () {
            dropzoneInput.click();
        });

        ["dragenter", "dragover"].forEach(function (eventName) {
            dropzoneBox.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzoneBox.classList.add("drag-over");
            }, false);
        });

        ["dragleave", "drop"].forEach(function (eventName) {
            dropzoneBox.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzoneBox.classList.remove("drag-over");
            }, false);
        });

        dropzoneBox.addEventListener("drop", function (e) {
            const dt = e.dataTransfer;
            if (dt && dt.files) {
                handleFiles(dt.files);
            }
        });

        dropzoneInput.addEventListener("change", function () {
            handleFiles(this.files);
        });
    }

    // Bind remove action for pre-rendered file preview cards
    document.querySelectorAll(".remove-file-btn").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const card = this.closest(".file-preview-card");
            if (card) {
                card.remove();
            }
        });
    });

    // 8. Coupon code demo button action
    const btnApplyCoupon = document.getElementById("btn-apply-coupon");
    if (btnApplyCoupon) {
        btnApplyCoupon.addEventListener("click", function () {
            alert("Coupon code applied!");
        });
    }
});
