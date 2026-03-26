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