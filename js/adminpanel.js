
function showSection(id) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
}

function toggleDark() {
    document.body.classList.toggle('dark');
}

document.addEventListener("DOMContentLoaded", function () {

    ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'].forEach(id => {
        let select = document.getElementById(id);
        if (!select) return;

        let selectedValue = select.dataset.selected;

        // X option
        let xOption = document.createElement("option");
        xOption.value = "";
        xOption.text = "X";

        if (!selectedValue || selectedValue === "NULL") {
            xOption.selected = true;
        }

        select.appendChild(xOption);

        // Numbers
        for (let i = 0; i <= 9; i++) {
            let opt = document.createElement("option");
            opt.value = i;
            opt.text = i;

            if (parseInt(selectedValue) === i) {
                opt.selected = true;
            }

            select.appendChild(opt);
        }
    });

});



function handleSaveLoading() {
    var btn = document.getElementById("saveBtn");
    btn.innerHTML = '<span class="spinner"></span> Saving...';
}