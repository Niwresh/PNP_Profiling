// main.js

document.addEventListener("DOMContentLoaded", function () {

    console.log("PNP Profiling System Loaded");

    /* =========================
       DELETE CONFIRMATION
    ========================= */

    const deleteButtons = document.querySelectorAll(".delete-btn");

    deleteButtons.forEach(function(btn){
        btn.addEventListener("click", function(e){

            const confirmDelete = confirm("Are you sure you want to delete this record?");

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

            tableRows.forEach(function(row){

                let text = row.innerText.toLowerCase();

                if(text.includes(filter)){
                    row.style.display = "";
                }else{
                    row.style.display = "none";
                }

            });

        });

    }



    /* =========================
       SIDEBAR TOGGLE
    ========================= */

    const toggleBtn = document.getElementById("menu-toggle");
    const sidebar = document.getElementById("sidebar");

    if(toggleBtn && sidebar){

        toggleBtn.addEventListener("click", function(){

            sidebar.classList.toggle("collapsed");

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
       FORM VALIDATION
    ========================= */

    const forms = document.querySelectorAll("form");

    forms.forEach(function(form){

        form.addEventListener("submit", function(e){

            const requiredFields = form.querySelectorAll("[required]");

            let valid = true;

            requiredFields.forEach(function(field){

                if(field.value.trim() === ""){

                    field.style.border = "1px solid red";
                    valid = false;

                }else{

                    field.style.border = "";

                }

            });

            if(!valid){

                e.preventDefault();
                alert("Please fill in all required fields.");

            }

        });

    });

});

document.addEventListener('DOMContentLoaded', function() {
    const religionSelect = document.getElementById('religion_select');
    const religionManual = document.getElementById('religion_manual');
    
    // When selecting from dropdown, copy to manual field
    religionSelect.addEventListener('change', function() {
        if (this.value && this.value !== 'Other') {
            religionManual.value = this.value;
        } else if (this.value === 'Other') {
            religionManual.value = '';
            religionManual.focus();
        }
    });
    
    // When typing manually, clear the selection
    religionManual.addEventListener('input', function() {
        if (this.value) {
            religionSelect.value = '';
        }
    });
    
    // If manual field has value on page load, clear selection
    if (religionManual.value) {
        religionSelect.value = '';
    }
});