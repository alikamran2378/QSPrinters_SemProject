// Laravel API ka base URL
const API_BASE = window.QS_API_BASE || "";

// Page load hone ke baad JavaScript start hoga.
document.addEventListener("DOMContentLoaded", function () {

    // HTML elements ko ID se access karne ka simple function.
    function getElement(id) {
        return document.getElementById(id);
    }

    const form = getElement("customOrderForm");

    const requiredIds = [
        "fullName",
        "email",
        "phone",
        "category",
        "productName",
        "quantity",
        "reqDate"
    ];

    // Ye fields sirf Delivery select karne par required hongi.
    const deliveryIds = [
        "city",
        "address",
        "delPhone"
    ];

    // Delivery method ke according required fields return karna.
    function getActiveRequiredIds() {

        const deliveryMethod = document.querySelector(
            'input[name="delivery_method"]:checked'
        ).value;

        if (deliveryMethod === "Delivery") {
            return requiredIds.concat(deliveryIds);
        }

        return requiredIds;
    }


    // =====================================
    // 2. REQUIRED DATE
    // =====================================

    // Aaj ki date lena.
    const today = new Date();

    // Aaj ki date ko YYYY-MM-DD format mein convert karna.
    const localToday =
        today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");


    // Aaj se 4 din baad ki date calculate karna.
    const minDate = new Date(
        today.getFullYear(),
        today.getMonth(),
        today.getDate() + 4
    );

    const minDateValue =
        minDate.getFullYear() + "-" +
        String(minDate.getMonth() + 1).padStart(2, "0") + "-" +
        String(minDate.getDate()).padStart(2, "0");


    // Date picker mein minimum date set karna.
    getElement("reqDate").min = minDateValue;


    // =====================================
    // 3. FORM VALIDATION
    // =====================================

    function checkField(element) {

        let isValid = true;

        const value = element.value.trim();


        // Check karna ke required field empty to nahi.
        if (value === "") {
            isValid = false;
        }


        // Email validation.
        if (isValid && element.id === "email") {

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

            if (!emailPattern.test(value)) {
                isValid = false;
            }

        }


        // Phone number validation.
        if (
            isValid &&
            (element.id === "phone" || element.id === "delPhone")
        ) {

            const phonePattern = /^[0-9+\-\s()]{7,15}$/;

            if (!phonePattern.test(value)) {
                isValid = false;
            }

        }


        // Quantity kam az kam 1 honi chahiye.
        if (isValid && element.id === "quantity") {

            if (!Number.isInteger(Number(value)) || Number(value) < 1) {
                isValid = false;
            }

        }


        // Required date aaj se kam az kam 4 din baad honi chahiye.
        if (isValid && element.id === "reqDate") {

            if (value < minDateValue) {
                isValid = false;
            }

        }


        // Delivery select hone par city aur address check karna.
        if (
            isValid &&
            (element.id === "city" || element.id === "address")
        ) {

            if (value.length < 2) {
                isValid = false;
            }

        }


        // Valid ya invalid class add karna.
        if (isValid) {
            element.classList.add("is-valid");
            element.classList.remove("is-invalid");
        } else {
            element.classList.add("is-invalid");
            element.classList.remove("is-valid");
        }

        return isValid;

    }


    // Required fields par validation events lagana.
    const allValidationIds = requiredIds.concat(deliveryIds);

    allValidationIds.forEach(function (id) {

        const element = getElement(id);


        // Field se bahar click karne par validation.
        element.addEventListener("blur", function () {
            checkField(element);
        });


        // Galat field ko type karte waqt dobara check karna.
        element.addEventListener("input", function () {

            if (element.classList.contains("is-invalid")) {
                checkField(element);
            }

        });

    });


    // =====================================
    // 4. SELECTABLE OPTION CARDS
    // =====================================

    function syncOptions() {

        const optionLabels = form.querySelectorAll(".opt");

        optionLabels.forEach(function (label) {

            const input = label.querySelector("input");

            if (input.checked) {
                label.classList.add("active");
            } else {
                label.classList.remove("active");
            }

        });

    }


    // =====================================
    // 5. CHARACTER COUNTER
    // =====================================

    const notes = getElement("notes");

    notes.addEventListener("input", function () {

        const totalCharacters = notes.value.length;

        getElement("charCount").textContent =
            totalCharacters + " / 500 characters";

    });


    // =====================================
    // 6. DESIGN FILE UPLOAD
    // =====================================

    const dropZone = getElement("dropZone");
    const fileInput = getElement("designFile");

    // Allowed file extensions.
    const allowedFiles = [
        "pdf",
        "jpg",
        "jpeg",
        "png",
        "ai",
        "psd"
    ];

    // Image preview ke liye URL save karna.
    let previewUrl = null;


    // Selected file ki information show karna.
    function showFile(file) {

        // File ka extension lena.
        const fileNameParts = file.name.split(".");
        const extension = fileNameParts.pop().toLowerCase();


        // File size 20 MB se zyada nahi honi chahiye.
        const maxSize = 20 * 1024 * 1024;

        if (!allowedFiles.includes(extension) || file.size > maxSize) {

            clearFile();

            if (file.size > maxSize) {
                getElement("fileError").textContent =
                    "File size must be 20 MB or less.";
            } else {
                getElement("fileError").textContent =
                    "Please choose a PDF, JPG, PNG, AI or PSD file.";
            }

            getElement("fileError").classList.remove("d-none");

            return;
        }


        // Purana error hide karna.
        getElement("fileError").classList.add("d-none");


        // File name aur size show karna.
        getElement("fileName").textContent = file.name;

        getElement("fileSize").textContent =
            (file.size / 1024 / 1024).toFixed(2) + " MB";


        // Check karna ke file image hai ya document.
        const isImage =
            extension === "jpg" ||
            extension === "jpeg" ||
            extension === "png";

        const imagePreview = getElement("filePreview");
        const fileIcon = getElement("fileIcon");


        if (isImage) {

            imagePreview.classList.remove("d-none");
            fileIcon.classList.add("d-none");

            // Browser mein image ka temporary preview banana.
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);

            imagePreview.src = previewUrl;

        } else {

            imagePreview.classList.add("d-none");
            fileIcon.classList.remove("d-none");

        }


        // File information show karna.
        getElement("fileInfo").classList.remove("d-none");

    }


    // Selected file remove karna.
    function clearFile() {

        fileInput.value = "";

        getElement("fileInfo").classList.add("d-none");


        // Purana temporary image URL remove karna.
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = null;

        getElement("filePreview").removeAttribute("src");

    }


    // Upload area par click karne se file browser open hoga.
    dropZone.addEventListener("click", function () {
        fileInput.click();
    });


    // Keyboard se Enter ya Space press karne par file browser open hoga.
    dropZone.addEventListener("keydown", function (event) {

        if (event.key === "Enter" || event.key === " ") {

            event.preventDefault();

            fileInput.click();

        }

    });


    // File select hone par uski information show karna.
    fileInput.addEventListener("change", function () {

        if (fileInput.files.length > 0) {
            showFile(fileInput.files[0]);
        }

    });


    // Remove button se selected file clear karna.
    getElement("removeFile").addEventListener("click", function () {
        clearFile();
    });


    // Drag and drop events.
    dropZone.addEventListener("dragenter", function (event) {

        event.preventDefault();

        dropZone.classList.add("dragover");

    });

    dropZone.addEventListener("dragover", function (event) {

        event.preventDefault();

        dropZone.classList.add("dragover");

    });

    dropZone.addEventListener("dragleave", function (event) {

        event.preventDefault();

        dropZone.classList.remove("dragover");

    });

    dropZone.addEventListener("drop", function (event) {

        event.preventDefault();

        dropZone.classList.remove("dragover");

        if (event.dataTransfer.files.length > 0) {

            fileInput.files = event.dataTransfer.files;

            showFile(fileInput.files[0]);

        }

    });


    // Design assistance select karne par upload area hide karna.
    const designOptions = form.querySelectorAll('input[name="has_design"]');

    designOptions.forEach(function (option) {

        option.addEventListener("change", function () {

            if (option.value === "no" && option.checked) {
                getElement("uploadWrap").classList.add("d-none");
            } else if (option.checked) {
                getElement("uploadWrap").classList.remove("d-none");
            }

        });

    });


    // =====================================
    // 7. DELIVERY METHOD
    // =====================================

    function syncDelivery() {

        const selectedDelivery = document.querySelector(
            'input[name="delivery_method"]:checked'
        ).value;

        const isDelivery = selectedDelivery === "Delivery";


        // Delivery fields show ya hide karna.
        if (isDelivery) {
            getElement("deliveryBox").classList.remove("d-none");
        } else {
            getElement("deliveryBox").classList.add("d-none");
        }


        // Delivery select hone par ye fields required hongi.
        getElement("city").required = isDelivery;
        getElement("address").required = isDelivery;
        getElement("delPhone").required = isDelivery;

    }


    // =====================================
    // 8. ORDER SUMMARY
    // =====================================

    // Selected radio buttons aur checkboxes ki values lena.
    function getCheckedValues(name) {

        const selectedInputs = form.querySelectorAll(
            'input[name="' + name + '"]:checked'
        );

        const values = [];

        selectedInputs.forEach(function (input) {
            values.push(input.value);
        });

        return values;

    }


    function updateSummary() {

        // Input ki value lena.
        function getValue(id) {
            return getElement(id).value.trim();
        }


        // Product dimensions.
        const length = getValue("length");
        const width = getValue("width");
        const height = getValue("height");

        let size = "";


        // Agar koi dimension enter ki gayi hai to size show karna.
        if (length || width || height) {

            const lengthValue = length || "?";
            const widthValue = width || "?";
            const heightValue = height || "?";

            size =
                lengthValue + " x " +
                widthValue + " x " +
                heightValue + " " +
                getValue("unit");

        }


        // Material aur thickness.
        let material = getValue("material");

        const thickness = getValue("thickness");

        if (thickness !== "Standard") {

            if (material !== "") {
                material = material + ", ";
            }

            material = material + thickness;

        }


        // Printing type aur sides.
        const printingType = document.querySelector(
            'input[name="printing"]:checked'
        ).value;

        let printing = printingType;

        if (printingType !== "No Printing") {

            const sides = document.querySelector(
                'input[name="sides"]:checked'
            ).value;

            printing = printingType + " - " + sides;

        }


        // Finishing options.
        const finishing = getCheckedValues("finishing[]");


        // Delivery method.
        const delivery = document.querySelector(
            'input[name="delivery_method"]:checked'
        ).value;


        // Summary ke fields update karna.
        function setSummary(id, value) {

            if (value === "") {
                getElement(id).textContent = "-";
            } else {
                getElement(id).textContent = value;
            }

        }

        setSummary("sCategory", getValue("category"));
        setSummary("sName", getValue("productName"));
        setSummary("sQty", getValue("quantity"));
        setSummary("sSize", size);
        setSummary("sMaterial", material);
        setSummary("sPrinting", printing);
        setSummary("sFinishing", finishing.join(", "));
        setSummary("sDelivery", delivery);


        // Check karna ke user ne koi product information enter ki hai.
        let hasInformation = false;

        if (
            getValue("category") ||
            getValue("productName") ||
            getValue("quantity") ||
            size ||
            getValue("material") ||
            finishing.length > 0 ||
            printingType !== "No Printing"
        ) {
            hasInformation = true;
        }


        // Information ke according summary show ya hide karna.
        if (hasInformation) {

            getElement("summaryEmpty").classList.add("d-none");
            getElement("summaryList").classList.remove("d-none");

        } else {

            getElement("summaryEmpty").classList.remove("d-none");
            getElement("summaryList").classList.add("d-none");

        }

    }


    // =====================================
    // 9. FINISHING SELECTION
    // =====================================

    const finishingOptions = form.querySelectorAll(
        'input[name="finishing[]"]'
    );

    finishingOptions.forEach(function (choice) {

        choice.addEventListener("change", function () {

            // Sirf ek finishing option select karne dena.
            if (choice.checked) {

                finishingOptions.forEach(function (otherChoice) {

                    if (otherChoice !== choice) {
                        otherChoice.checked = false;
                    }

                });

            }

            syncOptions();
            updateSummary();

        });

    });


    // Form ke input aur change events par summary update karna.
    form.addEventListener("input", function () {
        updateSummary();
    });

    form.addEventListener("change", function () {

        syncOptions();
        syncDelivery();
        updateSummary();

    });


    // =====================================
    // 10. PRODUCT PAGE SE DATA LENA
    // =====================================

    // URL se product aur category ki information lena.
    const params = new URLSearchParams(window.location.search);

    const selectedProduct = params.get("product");
    const selectedCategory = params.get("category");


    // Product name automatically fill karna.
    if (selectedProduct) {
        getElement("productName").value = selectedProduct;
    }


    // Category ko select karna agar woh list mein available hai.
    if (selectedCategory) {

        const categorySelect = getElement("category");

        for (let i = 0; i < categorySelect.options.length; i++) {

            const option = categorySelect.options[i];

            if (
                option.value === selectedCategory ||
                option.text === selectedCategory
            ) {

                categorySelect.value = selectedCategory;

                break;

            }

        }

    }


    // Initial page settings.
    syncOptions();
    syncDelivery();
    updateSummary();


    // =====================================
    // 11. LARAVEL VALIDATION FIELD MAPPING
    // =====================================

    // Laravel ke field names ko HTML IDs ke saath match karna.
    const fieldIds = {

        full_name: "fullName",
        email: "email",
        phone: "phone",

        category: "category",
        product_name: "productName",

        quantity: "quantity",
        required_date: "reqDate",

        city: "city",
        address: "address",
        delivery_phone: "delPhone"

    };


    // =====================================
    // 12. SHOW FORM ERROR
    // =====================================

    function showFormError(messages) {

        const errorBox = getElement("formError");

        // Purane error messages remove karna.
        errorBox.innerHTML = "";


        // Har error ko separate line mein show karna.
        messages.forEach(function (message) {

            const line = document.createElement("div");

            line.textContent = message;

            errorBox.appendChild(line);

        });


        // Error box show karna.
        errorBox.classList.remove("d-none");

        errorBox.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

    }


    // =====================================
    // 13. SUBMIT FORM TO LARAVEL API
    // =====================================

    form.addEventListener("submit", async function (event) {

        event.preventDefault();


        // Purana error hide karna.
        getElement("formError").classList.add("d-none");


        // Step 1: Browser mein required fields check karna.
        const fieldsToCheck = getActiveRequiredIds();

        let formIsValid = true;
        let firstInvalidField = null;


        fieldsToCheck.forEach(function (id) {

            const element = getElement(id);

            const isValid = checkField(element);

            if (!isValid) {

                formIsValid = false;

                if (firstInvalidField === null) {
                    firstInvalidField = element;
                }

            }

        });


        // Agar koi field invalid hai to form submit nahi hoga.
        if (!formIsValid) {

            firstInvalidField.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

            firstInvalidField.focus({
                preventScroll: true
            });

            return;

        }


        // Step 2: Submit button ko disable karna.
        const submitBtn = form.querySelector('button[type="submit"]');

        const originalButtonText = submitBtn.innerHTML;

        submitBtn.disabled = true;

        submitBtn.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';


        try {

            // Step 3: Form ka data collect karna.
            // FormData file upload ko bhi support karta hai.
            const formData = new FormData(form);


            // Step 4: Laravel API ko request bhejna.
            const response = await fetch(
                API_BASE + "/api/custom-orders",
                {
                    method: "POST",

                    headers: {
                        Accept: "application/json"
                    },

                    body: formData
                }
            );


            // API response ko JSON mein convert karna.
            const data = await response.json().catch(function () {
                return {};
            });


            // Step 5: Laravel validation errors handle karna.
            if (response.status === 422) {

                const otherErrors = [];

                const errors = data.errors || {};


                // Laravel ke har error ko check karna.
                Object.entries(errors).forEach(function (entry) {

                    const fieldName = entry[0];
                    const messages = entry[1];

                    const elementId = fieldIds[fieldName];


                    if (elementId) {

                        const element = getElement(elementId);

                        element.classList.add("is-invalid");
                        element.classList.remove("is-valid");


                        // HTML ka invalid feedback update karna.
                        const feedback = element.parentElement.querySelector(
                            ".invalid-feedback"
                        );

                        if (feedback) {
                            feedback.textContent = messages[0];
                        }

                    } else {

                        otherErrors.push(messages[0]);

                    }

                });


                // Aise errors show karna jo kisi direct input se related nahi.
                if (otherErrors.length > 0) {
                    showFormError(otherErrors);
                }


                // Pehli invalid field par user ko le jana.
                const activeFields = getActiveRequiredIds();

                let firstBadField = null;

                activeFields.forEach(function (id) {

                    const element = getElement(id);

                    if (
                        firstBadField === null &&
                        element.classList.contains("is-invalid")
                    ) {
                        firstBadField = element;
                    }

                });


                if (firstBadField) {

                    firstBadField.scrollIntoView({
                        behavior: "smooth",
                        block: "center"
                    });

                }

                return;

            }


            // Step 6: Other server errors handle karna.
            if (!response.ok) {

                throw new Error(
                    data.message || "Server error (" + response.status + ")"
                );

            }


            // Step 7: Successful order ka reference number show karna.
            getElement("orderRef").textContent = data.reference || "-";


            // Success modal open karna.
            const successModal = bootstrap.Modal.getOrCreateInstance(
                getElement("successModal")
            );

            successModal.show();


        } catch (error) {

            // Error console mein show karna.
            console.error(error);


            // User ko error message show karna.
            showFormError([
                "Sorry, we could not send your order. Please check your connection and try again."
            ]);


        } finally {

            // Submit button ko dobara enable karna.
            submitBtn.disabled = false;

            submitBtn.innerHTML = originalButtonText;

        }

    });


    // =====================================
    // 14. RESET FORM
    // =====================================

    function resetAll() {

        // Form ki values default par reset karna.
        form.reset();


        // Selected file remove karna.
        clearFile();


        // Validation classes remove karna.
        const validationFields = form.querySelectorAll(
            ".is-valid, .is-invalid"
        );

        validationFields.forEach(function (element) {

            element.classList.remove("is-valid");
            element.classList.remove("is-invalid");

        });


        // Upload area show karna.
        getElement("uploadWrap").classList.remove("d-none");


        // File error hide karna.
        getElement("fileError").classList.add("d-none");


        // Character counter reset karna.
        getElement("charCount").textContent = "0 / 500 characters";


        // Form error hide karna.
        getElement("formError").classList.add("d-none");


        // Form ke options aur summary update karna.
        syncOptions();
        syncDelivery();
        updateSummary();

    }


    // Clear Form button.
    getElement("resetBtn").addEventListener("click", function () {
        resetAll();
    });


    // Success modal close hone ke baad form reset karna.
    getElement("successModal").addEventListener(
        "hidden.bs.modal",
        function () {
            resetAll();
        }
    );

});
