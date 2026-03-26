document.addEventListener("DOMContentLoaded", function () {
    console.log("PNP Profiling System Loaded - Version 2.0");

    /* =========================
       UPDATE DATE AND TIME
    ========================= */
    function updateDateTime() {
        const dateTimeElement = document.getElementById('currentDateTime');
        if (dateTimeElement) {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            dateTimeElement.textContent = now.toLocaleDateString('en-US', options);
        }
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    /* =========================
       DELETE CONFIRMATION
    ========================= */
    const deleteButtons = document.querySelectorAll(".delete-btn");
    deleteButtons.forEach(function(btn){
        btn.addEventListener("click", function(e){
            const confirmDelete = confirm("⚠️ Are you sure you want to delete this record? This action cannot be undone!");
            if(!confirmDelete){
                e.preventDefault();
            }
        });
    });

    /* =========================
       AUTO HIDE ALERT MESSAGES
    ========================= */
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach(function(alert){
        setTimeout(function(){
            alert.style.opacity = "0";
            alert.style.transition = "0.5s";
            setTimeout(function(){
                alert.style.display = "none";
            },500);
        },3000);
    });

    /* =========================
       SIMPLE TABLE SEARCH
    ========================= */
    const searchInput = document.getElementById("searchInput");
    if(searchInput){
        searchInput.addEventListener("keyup", function(){
            let filter = searchInput.value.toLowerCase();
            let tableRows = document.querySelectorAll("table tbody tr");
            let visibleCount = 0;
            
            tableRows.forEach(function(row){
                let text = row.innerText.toLowerCase();
                if(text.includes(filter)){
                    row.style.display = "";
                    visibleCount++;
                }else{
                    row.style.display = "none";
                }
            });
            
            // Show/hide no results message
            let noResultsMsg = document.getElementById("noResultsMsg");
            if(visibleCount === 0 && tableRows.length > 0){
                if(!noResultsMsg){
                    noResultsMsg = document.createElement("tr");
                    noResultsMsg.id = "noResultsMsg";
                    noResultsMsg.innerHTML = '<td colspan="100%" class="text-center">No matching records found</td>';
                    document.querySelector("table tbody").appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = "";
            } else if(noResultsMsg){
                noResultsMsg.style.display = "none";
            }
        });
    }

    /* =========================
       SIDEBAR TOGGLE WITH ANIMATION
    ========================= */
    const toggleBtn = document.getElementById("menu-toggle");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.querySelector(".main-content");
    
    if(toggleBtn && sidebar){
        // Check localStorage for sidebar state
        const sidebarState = localStorage.getItem("sidebarCollapsed");
        if(sidebarState === "true") {
            sidebar.classList.add("collapsed");
            if(mainContent) mainContent.style.marginLeft = "70px";
        }
        
        toggleBtn.addEventListener("click", function(){
            sidebar.classList.toggle("collapsed");
            
            // Save state to localStorage
            const isCollapsed = sidebar.classList.contains("collapsed");
            localStorage.setItem("sidebarCollapsed", isCollapsed);
            
            // Adjust main content margin
            if(mainContent) {
                mainContent.style.marginLeft = isCollapsed ? "70px" : "260px";
            }
        });
    }

    /* =========================
       PRINT CERTIFICATE
    ========================= */
    const printBtn = document.querySelector(".print-btn");
    if(printBtn){
        printBtn.addEventListener("click", function(){
            window.print();
        });
    }

    /* =========================
       ENHANCED FORM VALIDATION
    ========================= */
    const forms = document.querySelectorAll("form");
    forms.forEach(function(form){
        form.addEventListener("submit", function(e){
            const requiredFields = form.querySelectorAll("[required]");
            let valid = true;
            let firstInvalid = null;
            
            requiredFields.forEach(function(field){
                if(field.value.trim() === ""){
                    field.style.border = "2px solid red";
                    field.style.backgroundColor = "#fff0f0";
                    valid = false;
                    if(!firstInvalid) firstInvalid = field;
                }else{
                    field.style.border = "";
                    field.style.backgroundColor = "";
                }
            });
            
            // Validate email if present
            const emailField = form.querySelector('input[type="email"]');
            if(emailField && emailField.value){
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if(!emailPattern.test(emailField.value)){
                    emailField.style.border = "2px solid red";
                    emailField.style.backgroundColor = "#fff0f0";
                    valid = false;
                    if(!firstInvalid) firstInvalid = emailField;
                    alert("Please enter a valid email address");
                }
            }
            
            // Validate phone number if present
            const phoneField = form.querySelector('input[type="tel"]');
            if(phoneField && phoneField.value){
                const phonePattern = /^[0-9+\-\s()]{10,15}$/;
                if(!phonePattern.test(phoneField.value)){
                    phoneField.style.border = "2px solid red";
                    phoneField.style.backgroundColor = "#fff0f0";
                    valid = false;
                    if(!firstInvalid) firstInvalid = phoneField;
                    alert("Please enter a valid phone number (10-15 digits)");
                }
            }
            
            if(!valid){
                e.preventDefault();
                alert("❌ Please fill in all required fields correctly.");
                if(firstInvalid){
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
        
        // Clear error styling on focus
        form.querySelectorAll("input, select, textarea").forEach(function(field){
            field.addEventListener("focus", function(){
                this.style.border = "";
                this.style.backgroundColor = "";
            });
        });
    });

    /* =========================
       RELIGION DROPDOWN SYNC
    ========================= */
    const religionSelect = document.getElementById('religion_select');
    const religionManual = document.getElementById('religion_manual');
    
    if(religionSelect && religionManual){
        religionSelect.addEventListener('change', function() {
            if (this.value && this.value !== 'Other') {
                religionManual.value = this.value;
            } else if (this.value === 'Other') {
                religionManual.value = '';
                religionManual.focus();
            }
        });
        
        religionManual.addEventListener('input', function() {
            if (this.value) {
                religionSelect.value = '';
            }
        });
        
        if (religionManual.value) {
            religionSelect.value = '';
        }
    }

    /* =========================
       EXPORT DATA FUNCTIONALITY
    ========================= */
    const exportBtn = document.getElementById("exportBtn");
    if(exportBtn){
        exportBtn.addEventListener("click", function(){
            const table = document.querySelector("table");
            if(table){
                let csv = [];
                const rows = table.querySelectorAll("tr");
                
                rows.forEach(function(row){
                    const rowData = [];
                    const cols = row.querySelectorAll("td, th");
                    cols.forEach(function(col){
                        rowData.push('"' + col.innerText.replace(/"/g, '""') + '"');
                    });
                    csv.push(rowData.join(","));
                });
                
                const csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
                const downloadLink = document.createElement("a");
                downloadLink.download = "pnp_profiles_export.csv";
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.click();
            }
        });
    }

    /* =========================
       REFRESH DATA BUTTON
    ========================= */
    const refreshBtn = document.getElementById("refreshBtn");
    if(refreshBtn){
        refreshBtn.addEventListener("click", function(){
            location.reload();
        });
    }

    /* =========================
       ANIMATED COUNTER FOR STATISTICS
    ========================= */
    function animateNumber(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const currentValue = Math.floor(progress * (end - start) + start);
            element.textContent = currentValue.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
    
    // Animate numbers on dashboard load
    const numberElements = document.querySelectorAll(".card .number");
    numberElements.forEach(function(element){
        const finalValue = parseInt(element.textContent.replace(/,/g, '')) || 0;
        if(finalValue > 0){
            element.textContent = "0";
            animateNumber(element, 0, finalValue, 1000);
        }
    });

    /* =========================
       TOOLTIP FUNCTIONALITY
    ========================= */
    const tooltipElements = document.querySelectorAll("[data-tooltip]");
    tooltipElements.forEach(function(element){
        element.addEventListener("mouseenter", function(e){
            const tooltipText = this.getAttribute("data-tooltip");
            const tooltip = document.createElement("div");
            tooltip.className = "custom-tooltip";
            tooltip.textContent = tooltipText;
            tooltip.style.position = "absolute";
            tooltip.style.background = "#333";
            tooltip.style.color = "#fff";
            tooltip.style.padding = "5px 10px";
            tooltip.style.borderRadius = "4px";
            tooltip.style.fontSize = "12px";
            tooltip.style.zIndex = "1000";
            tooltip.style.whiteSpace = "nowrap";
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + "px";
            tooltip.style.top = (rect.top - 30) + "px";
            
            this.addEventListener("mouseleave", function(){
                tooltip.remove();
            });
        });
    });

    /* =========================
       KEYBOARD SHORTCUTS
    ========================= */
    document.addEventListener("keydown", function(e){
        // Ctrl + S to save form
        if(e.ctrlKey && e.key === 's'){
            e.preventDefault();
            const activeForm = document.querySelector("form");
            if(activeForm){
                activeForm.dispatchEvent(new Event('submit'));
            }
        }
        
        // Ctrl + F to focus search
        if(e.ctrlKey && e.key === 'f'){
            e.preventDefault();
            const searchField = document.getElementById("searchInput");
            if(searchField){
                searchField.focus();
            }
        }
        
        // Escape to clear search
        if(e.key === 'Escape'){
            const searchField = document.getElementById("searchInput");
            if(searchField && searchField.value){
                searchField.value = '';
                searchField.dispatchEvent(new Event('keyup'));
            }
        }
        
        // Escape to close modal
        if(e.key === 'Escape'){
            const modal = document.getElementById('viewProfileModal');
            if(modal && modal.style.display === 'block'){
                closeModal();
            }
        }
    });

    /* =========================
       CONFIRMATION FOR DANGEROUS ACTIONS
    ========================= */
    const dangerousButtons = document.querySelectorAll(".danger-action");
    dangerousButtons.forEach(function(btn){
        btn.addEventListener("click", function(e){
            const confirmAction = confirm("⚠️ This action cannot be undone. Are you sure you want to continue?");
            if(!confirmAction){
                e.preventDefault();
            }
        });
    });
});

/* =========================
   VIEW PROFILE FUNCTION
========================= */
let currentProfileData = null;

function viewProfile(id) {
    const modal = document.getElementById('viewProfileModal');
    const modalBody = document.getElementById('profileDetails');
    
    // Show modal with loading state
    modal.style.display = 'block';
    modalBody.innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i> Loading profile details...</div>';
    
    // Fetch profile data
    fetch(`get_profile.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                currentProfileData = data.profile;
                displayProfileDetails(data.profile);
            } else {
                modalBody.innerHTML = `<div class="error">Error: ${data.message}</div>`;
            }
        })
        .catch(error => {
            modalBody.innerHTML = `<div class="error">Error loading profile: ${error.message}</div>`;
        });
}

function displayProfileDetails(profile) {
    const modalBody = document.getElementById('profileDetails');
    
    // Parse additional data if exists
    let additionalData = {};
    if(profile.additional_data) {
        try {
            additionalData = JSON.parse(profile.additional_data);
        } catch(e) {
            console.log('No additional data');
        }
    }
    
    // Calculate age if birthdate is provided
    let age = additionalData.age || '';
    if(profile.birthdate && !age) {
        const birthDate = new Date(profile.birthdate);
        const today = new Date();
        let calculatedAge = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            calculatedAge--;
        }
        age = calculatedAge;
    }
    
    const html = `
        <div class="profile-details-container" id="profilePrintArea">
            <div class="profile-header-print">
                <div class="print-logo">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Republic of the Philippines</h3>
                    <h2>PHILIPPINE NATIONAL POLICE</h2>
                    <p>Manolo Fortich Police Station</p>
                </div>
                <div class="print-title">
                    <h1>PERSONAL DATA SHEET</h1>
                    <p>Profiling ID: ${escapeHtml(profile.profiling_id)}</p>
                </div>
            </div>
            
            <div class="profile-details-grid">
                <div class="detail-section">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    <div class="detail-item">
                        <span class="detail-label">Profiling ID:</span>
                        <span class="detail-value"><strong>${escapeHtml(profile.profiling_id)}</strong></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Full Name:</span>
                        <span class="detail-value">${escapeHtml(profile.first_name)} ${escapeHtml(profile.last_name)}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Alias:</span>
                        <span class="detail-value">${escapeHtml(profile.alias || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Gender:</span>
                        <span class="detail-value">${escapeHtml(profile.gender)}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date of Birth:</span>
                        <span class="detail-value">${profile.birthdate ? formatDate(profile.birthdate) : '—'}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Age:</span>
                        <span class="detail-value">${age || '—'}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Place of Birth:</span>
                        <span class="detail-value">${escapeHtml(additionalData.pob || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Civil Status:</span>
                        <span class="detail-value">${escapeHtml(additionalData.civil_status || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Citizenship:</span>
                        <span class="detail-value">${escapeHtml(additionalData.citizenship || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Religion:</span>
                        <span class="detail-value">${escapeHtml(additionalData.religion || '—')}</span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3><i class="fas fa-map-marker-alt"></i> Address Information</h3>
                    <div class="detail-item">
                        <span class="detail-label">Present Address:</span>
                        <span class="detail-value">${escapeHtml(profile.address || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Barangay:</span>
                        <span class="detail-value">${escapeHtml(profile.barangay || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Provincial Address:</span>
                        <span class="detail-value">${escapeHtml(additionalData.provincial_address || '—')}</span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3><i class="fas fa-user-friends"></i> Physical Characteristics</h3>
                    <div class="detail-item">
                        <span class="detail-label">Height:</span>
                        <span class="detail-value">${escapeHtml(additionalData.height || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Weight:</span>
                        <span class="detail-value">${escapeHtml(additionalData.weight || '—')} kg</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Eyes Color:</span>
                        <span class="detail-value">${escapeHtml(additionalData.eyes_color || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Hair Color:</span>
                        <span class="detail-value">${escapeHtml(additionalData.hair_color || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Complexion:</span>
                        <span class="detail-value">${escapeHtml(additionalData.complexion || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Built:</span>
                        <span class="detail-value">${escapeHtml(additionalData.built || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Distinguishing Marks:</span>
                        <span class="detail-value">${escapeHtml(additionalData.distinguishing_marks || '—')}</span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3><i class="fas fa-briefcase"></i> Occupation & Education</h3>
                    <div class="detail-item">
                        <span class="detail-label">Occupation:</span>
                        <span class="detail-value">${escapeHtml(additionalData.occupation || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Company/Office:</span>
                        <span class="detail-value">${escapeHtml(additionalData.company_office || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Educational Attainment:</span>
                        <span class="detail-value">${escapeHtml(additionalData.educational_attainment || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Technical Skills:</span>
                        <span class="detail-value">${escapeHtml(additionalData.technical_skills || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Ethnic Group:</span>
                        <span class="detail-value">${escapeHtml(additionalData.ethnic_group || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Language/Dialect:</span>
                        <span class="detail-value">${escapeHtml(additionalData.language_dialect || '—')}</span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3><i class="fas fa-chart-line"></i> Status Information</h3>
                    <div class="detail-item">
                        <span class="detail-label">Current Status:</span>
                        <span class="detail-value">
                            <span class="status-badge status-${getStatusClass(profile.status)}">${escapeHtml(profile.status)}</span>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Group Affiliation:</span>
                        <span class="detail-value">${escapeHtml(additionalData.group_affiliation || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Position/Role:</span>
                        <span class="detail-value">${escapeHtml(additionalData.position || '—')}</span>
                    </div>
                </div>
                
                <div class="detail-section full-width">
                    <h3><i class="fas fa-gavel"></i> Arrest Information</h3>
                    <div class="detail-item">
                        <span class="detail-label">Previous Arrest Record:</span>
                        <span class="detail-value">${escapeHtml(additionalData.previous_arrest_record || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Specific Charge:</span>
                        <span class="detail-value">${escapeHtml(additionalData.specific_charge || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date/Time/Place of Arrest:</span>
                        <span class="detail-value">${escapeHtml(additionalData.date_time_place_arrest || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Arresting Officer:</span>
                        <span class="detail-value">${escapeHtml(additionalData.arresting_officer || '—')}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Arresting Officer Unit:</span>
                        <span class="detail-value">${escapeHtml(additionalData.arresting_officer_unit || '—')}</span>
                    </div>
                </div>
            </div>
            
            <div class="profile-footer">
                <div class="signature-line">
                    <hr>
                    <p>Signature over Printed Name</p>
                </div>
                <div class="date-line">
                    <hr>
                    <p>Date: ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                </div>
            </div>
        </div>
    `;
    
    modalBody.innerHTML = html;
}

/* =========================
   PRINT PROFILE FUNCTION
========================= */
function printProfile() {
    const printContent = document.getElementById('profilePrintArea');
    if(printContent && currentProfileData) {
        const originalTitle = document.title;
        document.title = `PNP_Profile_${currentProfileData.profiling_id}`;
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>PNP Profile - ${currentProfileData.profiling_id}</title>
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
                <style>
                    body {
                        font-family: 'Segoe UI', Arial, sans-serif;
                        padding: 40px;
                        margin: 0;
                        background: white;
                    }
                    .profile-print-container {
                        max-width: 1100px;
                        margin: 0 auto;
                        background: white;
                    }
                    .profile-header-print {
                        text-align: center;
                        margin-bottom: 30px;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #003366;
                    }
                    .print-logo i {
                        font-size: 48px;
                        color: #003366;
                    }
                    .print-logo h3 {
                        margin: 5px 0;
                        color: #666;
                        font-size: 14px;
                    }
                    .print-logo h2 {
                        margin: 5px 0;
                        color: #003366;
                        font-size: 20px;
                    }
                    .print-logo p {
                        margin: 5px 0;
                        color: #777;
                    }
                    .print-title h1 {
                        color: #003366;
                        margin-top: 20px;
                        font-size: 24px;
                    }
                    .print-title p {
                        font-size: 14px;
                        color: #555;
                        margin-top: 5px;
                    }
                    .profile-details-grid {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 25px;
                        margin: 20px 0;
                    }
                    .detail-section {
                        break-inside: avoid;
                        margin-bottom: 20px;
                    }
                    .detail-section.full-width {
                        grid-column: 1 / -1;
                    }
                    .detail-section h3 {
                        color: #003366;
                        border-bottom: 2px solid #e0e0e0;
                        padding-bottom: 8px;
                        margin-bottom: 15px;
                        font-size: 18px;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                    }
                    .detail-item {
                        margin-bottom: 12px;
                        display: flex;
                        flex-wrap: wrap;
                    }
                    .detail-label {
                        font-weight: 600;
                        width: 180px;
                        color: #555;
                        font-size: 13px;
                    }
                    .detail-value {
                        flex: 1;
                        color: #333;
                        font-size: 13px;
                    }
                    .status-badge {
                        display: inline-block;
                        padding: 3px 10px;
                        border-radius: 12px;
                        font-size: 12px;
                        font-weight: 600;
                    }
                    .status-monitoring { background: #fff3cd; color: #856404; }
                    .status-rehab { background: #d1ecf1; color: #0c5460; }
                    .status-cleared { background: #d4edda; color: #155724; }
                    .status-arrested { background: #f8d7da; color: #721c24; }
                    .status-wanted { background: #e2e3e5; color: #383d41; }
                    .profile-footer {
                        margin-top: 40px;
                        padding-top: 20px;
                        border-top: 1px solid #e0e0e0;
                        display: flex;
                        justify-content: space-between;
                    }
                    .signature-line, .date-line {
                        width: 45%;
                    }
                    .signature-line hr, .date-line hr {
                        margin: 10px 0;
                        border: none;
                        border-top: 1px solid #999;
                    }
                    .signature-line p, .date-line p {
                        font-size: 12px;
                        color: #777;
                        text-align: center;
                    }
                    @media print {
                        body {
                            padding: 0;
                        }
                        .no-print {
                            display: none;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="profile-print-container">
                    ${printContent.outerHTML}
                </div>
                <div class="no-print" style="text-align: center; margin-top: 30px; padding: 20px;">
                    <button onclick="window.print()" style="padding: 10px 20px; background: #003366; color: white; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px;">
                        <i class="fas fa-print"></i> Print Now
                    </button>
                    <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-times"></i> Close
                    </button>
                </div>
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                        }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
        
        document.title = originalTitle;
    } else {
        showAlert('error', 'No profile data to print');
    }
}

/* =========================
   DOWNLOAD PROFILE AS WORD DOCUMENT
========================= */
function downloadProfile() {
    const printContent = document.getElementById('profilePrintArea');
    if(printContent && currentProfileData) {
        // Create Word document content
        const wordHtml = `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>PNP Profile - ${currentProfileData.profiling_id}</title>
                <style>
                    body {
                        font-family: 'Times New Roman', Times, serif;
                        margin: 1.5in 1in;
                        font-size: 12pt;
                        line-height: 1.4;
                    }
                    .profile-header-print {
                        text-align: center;
                        margin-bottom: 30px;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #000000;
                    }
                    .print-logo {
                        margin-bottom: 15px;
                    }
                    .print-logo h3 {
                        margin: 5px 0;
                        font-size: 14pt;
                    }
                    .print-logo h2 {
                        margin: 5px 0;
                        font-size: 18pt;
                        font-weight: bold;
                    }
                    .print-logo p {
                        margin: 5px 0;
                        font-size: 12pt;
                    }
                    .print-title h1 {
                        font-size: 20pt;
                        margin-top: 20px;
                        margin-bottom: 5px;
                    }
                    .print-title p {
                        font-size: 12pt;
                    }
                    .profile-details-grid {
                        margin: 20px 0;
                    }
                    .detail-section {
                        margin-bottom: 25px;
                        page-break-inside: avoid;
                    }
                    .detail-section.full-width {
                        clear: both;
                    }
                    .detail-section h3 {
                        color: #003366;
                        border-bottom: 2px solid #000000;
                        padding-bottom: 5px;
                        margin-bottom: 15px;
                        font-size: 14pt;
                        font-weight: bold;
                        background: #f0f0f0;
                        padding: 8px;
                    }
                    .detail-item {
                        margin-bottom: 8px;
                        display: flex;
                        flex-wrap: wrap;
                    }
                    .detail-label {
                        font-weight: bold;
                        width: 200px;
                        color: #000000;
                    }
                    .detail-value {
                        flex: 1;
                        color: #000000;
                    }
                    .status-badge {
                        display: inline-block;
                        padding: 2px 8px;
                        font-weight: bold;
                    }
                    .profile-footer {
                        margin-top: 40px;
                        padding-top: 20px;
                        border-top: 1px solid #000000;
                        display: flex;
                        justify-content: space-between;
                    }
                    .signature-line, .date-line {
                        width: 45%;
                    }
                    .signature-line hr, .date-line hr {
                        margin: 10px 0;
                        border: none;
                        border-top: 1px solid #000000;
                    }
                    .signature-line p, .date-line p {
                        text-align: center;
                        font-size: 10pt;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 10px 0;
                    }
                    table th, table td {
                        border: 1px solid #000000;
                        padding: 8px;
                        text-align: left;
                    }
                    table th {
                        background: #f0f0f0;
                        font-weight: bold;
                    }
                    @media print {
                        body {
                            margin: 0.5in;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="profile-print-container">
                    <!-- Header -->
                    <div class="profile-header-print">
                        <div class="print-logo">
                            <h3>Republic of the Philippines</h3>
                            <h2>PHILIPPINE NATIONAL POLICE</h2>
                            <h3>BUKIDNON POLICE PROVINCIAL OFFICE</h3>
                            <h4>MANOLO FORTICH POLICE STATION</h4>
                            <p>Poblacion, Manolo Fortich, Bukidnon, 8703</p>
                            <p>📞 (088) 228-2244 | 📧 mfs.pnp@pgmail.com</p>
                        </div>
                        <div class="print-title">
                            <h1>PERSONAL DATA SHEET</h1>
                            <p><strong>Profiling ID:</strong> ${escapeHtml(currentProfileData.profiling_id)}</p>
                            <p><strong>Date Generated:</strong> ${new Date().toLocaleString()}</p>
                        </div>
                    </div>
                    
                    ${printContent.outerHTML}
                    
                    <!-- Footer -->
                    <div class="profile-footer">
                        <div class="signature-line">
                            <hr>
                            <p>Signature over Printed Name</p>
                        </div>
                        <div class="date-line">
                            <hr>
                            <p>Date: ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px; text-align: center; font-size: 9pt; color: #666;">
                        <p>PNP Profiling System - Official Document | Generated on ${new Date().toLocaleString()}</p>
                    </div>
                </div>
            </body>
            </html>
        `;
        
        // Create blob and trigger download as .doc file
        const blob = new Blob([wordHtml], { type: 'application/msword' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `PNP_Profile_${currentProfileData.profiling_id}_${currentProfileData.first_name}_${currentProfileData.last_name}.doc`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        
        // Show success message
        showAlert('success', 'Profile downloaded as Word document!');
    } else {
        showAlert('error', 'No profile data to download');
    }
}

/* =========================
   SHOW ALERT FUNCTION (Add this if not exists)
========================= */
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
        ${message}
    `;
    
    const container = document.querySelector('.container');
    if(container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => {
            alertDiv.style.opacity = '0';
            alertDiv.style.transition = '0.5s';
            setTimeout(() => {
                alertDiv.remove();
            }, 500);
        }, 3000);
    }
}
/* =========================
   HELPER FUNCTIONS
========================= */
function escapeHtml(text) {
    if(!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateString) {
    if(!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
}

function getStatusClass(status) {
    switch(status) {
        case 'Under Monitoring': return 'monitoring';
        case 'Rehabilitation': return 'rehab';
        case 'Cleared': return 'cleared';
        case 'Arrested': return 'arrested';
        case 'Wanted': return 'wanted';
        default: return '';
    }
}
/* =========================
   EDIT PROFILE FUNCTION
========================= */
function editProfile(id) {
    if(confirm('✏️ Do you want to edit this profile?')) {
        window.location.href = `edit_profile.php?id=${id}`;
    }
}

/* =========================
   DELETE PROFILE FUNCTION
========================= */
function deleteProfile(id, name) {
    if(confirm(`⚠️ Are you sure you want to delete the profile of ${name}?\n\nThis action cannot be undone!`)) {
        // Use fetch API for AJAX delete
        fetch(`delete_profile.php?id=${id}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Remove row from table
                const row = document.getElementById(`row-${id}`);
                if(row) {
                    row.remove();
                }
                // Show success message
                showAlert('success', data.message);
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            showAlert('error', 'Error deleting profile: ' + error.message);
        });
    }
}

/* =========================
   GENERATE COC FUNCTION
========================= */
function generateCOC(id) {
    window.location.href = `../certificates/generate_coc.php?id=${id}`;
}

/* =========================
   MODAL FUNCTIONS
========================= */
function closeModal() {
    const modal = document.getElementById('viewProfileModal');
    if(modal) {
        modal.style.display = 'none';
    }
}

// Close modal when clicking on X or outside
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('viewProfileModal');
    if(modal) {
        const closeBtn = modal.querySelector('.close');
        if(closeBtn) {
            closeBtn.onclick = closeModal;
        }
        
        window.onclick = function(event) {
            if(event.target === modal) {
                closeModal();
            }
        }
    }
});

/* =========================
   HELPER FUNCTIONS
========================= */
function escapeHtml(text) {
    if(!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateString) {
    if(!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
}

function getStatusClass(status) {
    switch(status) {
        case 'Under Monitoring': return 'monitoring';
        case 'Rehabilitation': return 'rehab';
        case 'Cleared': return 'cleared';
        case 'Arrested': return 'arrested';
        case 'Wanted': return 'wanted';
        default: return '';
    }
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
        ${message}
    `;
    
    const container = document.querySelector('.container');
    if(container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => {
            alertDiv.style.opacity = '0';
            alertDiv.style.transition = '0.5s';
            setTimeout(() => {
                alertDiv.remove();
            }, 500);
        }, 3000);
    }
}