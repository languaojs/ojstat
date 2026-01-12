class Viper {

    constructor(options) {
        this.options = options;
    }

    static init() {

        if (typeof AOS !== 'undefined') {
            AOS.init();
        }

        const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
        const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));

    }

    static image_previewer(options) {
        const { image_file, preview_element } = options;
        if (image_file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                const image_container = `
                    <div style="position: relative; display: inline-block;">
                        <img src="${e.target.result}" class="img-fluid" style="width: 100%;" />
                        <div style="
                            position: absolute;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            font-size: 30px;
                            font-weight: bold;
                            color: white;
                            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
                            opacity: 0.7;
                        ">PREVIEW</div>
                    </div>
                `;
                $(preview_element).html(image_container);
            };
            reader.readAsDataURL(image_file);
        }
    }

    static get_image_info(image) {
        return new Promise((resolve, reject) => {
            if (image) {
                let reader = new FileReader();
                reader.onloadend = function (e) {
                    const mimeType = image.type;
                    const base64 = reader.result.split(',')[1];
                    resolve({
                        imgType: mimeType,
                        imgBase64: base64
                    });
                };
                reader.onerror = function (error) {
                    reject(error); // Reject the Promise on error
                };
                reader.readAsDataURL(image);
            } else {
                resolve(null); // Resolve with null if no image
            }
        });
    }

    static run_file_check(options) {
        const { accepted_file_type, input_file, max_file_size, uploader_button, upload_info_element } = options;
        const file_type = input_file.type;
        const file_size = input_file.size / 1024 / 1024;
        $(upload_info_element).html("");
        if (file_type !== accepted_file_type) {
            $(uploader_button).prop('disabled', true);
            $(upload_info_element).append(`<span class='text-danger'><i class = 'fa-solid fa-triangle-exclamation'></i> File type must be ${accepted_file_type}</span> <br>`);
        } else {
            $(upload_info_element).append(`<span class='text-success'><i class = 'fa-solid fa-circle-check'></i> File type is ${accepted_file_type}.</span> <br>`);

            if (file_size > max_file_size) {
                $(uploader_button).prop('disabled', true);
                $(upload_info_element).append(`<span class='text-danger'><i class = 'fa-solid fa-triangle-exclamation'></i> The maximum size is ${max_file_size} MB!</span> <br>`);
            } else {
                $(uploader_button).prop('disabled', false);
                $(upload_info_element).append(`<span class='text-success'><i class = 'fa-solid fa-circle-check'></i> The file size is valid.</span> <br>`);
            }
        }
    }

    static run_file_uploader(options) {
        const { url, fileInput, uploadInfoId, fileName = null, targetDir } = options;
        const inputFileName = fileName ? fileName : fileInput.name;
        const formData = new FormData();
        formData.append('file', fileInput);
        formData.append('target_folder', targetDir);
        formData.append('file_name', inputFileName);
        const uploadInfoElement = $("#" + uploadInfoId);
        jQuery.ajax({
            url: url,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                uploadInfoElement.html(response);
            },
            error: function (err) {
                let errorMessage = "An error occurred.";
                if (err.responseJSON && err.responseJSON.message) {
                    errorMessage = err.responseJSON.message;
                } else if (err.statusText) {
                    errorMessage = err.statusText;
                }
                uploadInfoElement.html(errorMessage);
            }
        });
    }

    static is_ckeditor(editorId, height) {
        CKEDITOR.replace(editorId, {
            height: height,
        });
    }

    static get_ckeditor_content(editorId) {
        const editor_content = CKEDITOR.instances[editorId].getData();
        return editor_content;
    }

    static set_ckeditor_content(editorId, content) {
        const editor = CKEDITOR.instances[editorId].setData(content);
    }

    static is_tinyeditor(selector) {
        tinymce.init({
            selector: selector,
            license_key: 'gpl',
            promotion: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'fullscreen',
                'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic backcolor | ' +
                'alignleft aligncenter alignright alignjustify | ' +
                'bullist numlist outdent indent | image link code removeformat'
        });
    }

    static get_tinyeditor_content(selector) {
        const editor_content = tinymce.get(selector).getContent();
        return editor_content;
    }

    static set_tinyeditor_content(selector, content) {
        const editor_content = tinymce.get(selector).setContent(content);
        return editor_content;
    }

    static is_dataTable(table) {
        $(table).dataTable({
            dom: 'Bfrtip',
            buttons: [
                'copy', 'excel', 'pdf'
            ],
            buttons: [
                { extend: 'copy', className: 'btn btn-primary btn-sm' },
                { extend: 'excel', className: 'btn btn-success btn-sm' },
                { extend: 'pdf', className: 'btn btn-danger btn-sm' },
            ]
        });
    }

    static send_email(options) {
        const { email_url, sender_email, sender_name, email_subject, recipient_email, recipient_name, email_body, email_info_element } = options;
        $(email_info_element).html(`<p><i class = 'fa fa-circle-notch rotating text-info'></i> Sending email...</p>`);
        jQuery.ajax({
            url: email_url,
            method: "POST",
            data: {
                sender_email: sender_email,
                sender_name: sender_name,
                email_subject: email_subject,
                recipient_email: recipient_email,
                recipient_name: recipient_name,
                email_body: email_body
            },
            success: function (response) {
                $(email_info_element).html(response);
            },
            error: function (err) {
                $(email_info_element).html(err);
            }
        });
    }

    static generate_uuid(options) {
        const { url, uuidField, uuidCommand, uuidPrefix } = options;
        jQuery.ajax({
            url: url,
            method: 'POST',
            data: {
                uuidCommand: uuidCommand,
                uuidPrefix: uuidPrefix
            },
            success: function (uuid) {
                $(uuidField).val(uuid);
            }
        });
    }

    static check_password_strength(password) {
        var strength = 0;
        var text = '';
        var color = '';
        var className = '';
        var passwordLength = password.length;

        if (passwordLength >= 8) {
            strength += 25;
        }
        if (/\d/.test(password)) {
            strength += 25;
        }
        if (/[a-z]/.test(password)) {
            strength += 25;
        }
        if (/[A-Z]/.test(password)) {
            strength += 25;
        }
        if (strength <= 25) {
            text = 'Weak';
            color = '#ff4d4d';  // Red
            className = 'pass-weak';
        } else if (strength <= 50) {
            text = 'Medium';
            color = '#ffcc00';  // Orange
            className = 'pass-medium';
        } else {
            text = 'Strong';
            color = '#4CAF50';  // Green
            className = 'pass-strong';
        }
        return {
            percentage: strength,
            text: text,
            color: color,
            class: className
        };
    }

    static validate_email_format(email) {
        var mailregex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        return mailregex.test(email) ? "Valid" : "Invalid";
    }

    static check_email_availability(options) {
        const { url, email, infoElement } = options;
        jQuery.ajax({
            url: url,
            method: 'POST',
            data: {
                email: email
            },
            success: function (response) {
                $(infoElement).html(response);
            }
        });
    }

    static aPrint(printArea) {
        if ($(printArea).length == 0) {
            // alert('There is nothing to print here.');
            Swal.fire({
                title: 'Printer',
                text: 'There is nothing to print here!',
                icon: 'warning'
            });
        } else {
            $(printArea).printThis({
                importCSS: true,
                importStyle: true,
                copyTagClasses: true,
                copyTagStyles: true,
            });
        }
    }

    static generateCustomFilename(originalName) {
        const parts = originalName.split('.');
        const baseName = parts.slice(0, -1).join('.') || 'file';
        const extension = parts.pop().toLowerCase();
        const safeName = baseName.replace(/[^a-zA-Z0-9_-]/g, "_");

        const now = new Date();
        const dateStr = now.getFullYear().toString() +
            ("0" + (now.getMonth() + 1)).slice(-2) +
            ("0" + now.getDate()).slice(-2) +
            "_" +
            ("0" + now.getHours()).slice(-2) +
            ("0" + now.getMinutes()).slice(-2) +
            ("0" + now.getSeconds()).slice(-2);

        const randomHash = Math.random().toString(36).substring(2, 8);

        return `${dateStr}_${safeName}_${randomHash}.${extension}`;
    }


    static getLoader(loaderId, text) {
        return `<div id="${loaderId}" class="small my-2"><i class="fa fa-circle-notch rotating text-info-d"></i> ${text}</div>`;
    }

    static removeLoader(loaderId) {
        $("#" + loaderId).remove();
    }

    static setMessage(type, text) {
        return `<div class="alert alert-${type} shake-horizontal appMessage"> ${text}</div>`;
    }

    static removeMessage(className) {
        $("." + className).remove();
    }

    static autoSaveData(storageKey, rawdata) {
        try {
            const data = JSON.stringify(rawdata);
            localStorage.setItem(storageKey, data);
            console.log(`Autosaved data to localStorage with key: ${storageKey}`);
            return true;
        } catch (error) {
            console.error(`Error autosaving data to localStorage with key: ${storageKey}`);
            return false;
        }
    }

    static checkAutosavedData(storageKey) {
        try {
            const autoSavedData = localStorage.getItem(storageKey);
            if (autoSavedData) {
                console.log(`Autosaved data exists with key: ${storageKey}`);
                return true;
            } else {
                console.log(`Autosaved data does not exist with key: ${storageKey}`);
                return false;
            }
        } catch (error) {
            console.log(`Error checking autosaved data with key: ${storageKey}`);
            return false;
        }
    }

    static getAutosavedData(storageKey) {
        try {
            const autoSavedData = localStorage.getItem(storageKey);
            if (autoSavedData) {
                return JSON.parse(autoSavedData);
            } else {
                console.log(`No autosaved data found for this key: ${storageKey}`);
                return null;
            }
        } catch (error) {
            console.error(`Error retrieving autosaved data from localStorage with key: ${storageKey}`);
            return null;
        }
    }

    static clearAutosaveData(storageKey) {
        try {
            localStorage.removeItem(storageKey);
            console.log(`Cleared autosaved data from localStorage with key: ${storageKey}`);
            return true;
        } catch (error) {
            console.error(`Error clearing autosaved data from localStorage for key: ${storageKey}`, error);
            return false;
        }
    }

}