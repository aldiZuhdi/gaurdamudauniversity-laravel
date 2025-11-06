const toggleSidebar = document.getElementById("toggleSidebar");
const closeTab = document.getElementById("closeTab");
const sidebar = document.getElementById("sidebar");

toggleSidebar.addEventListener("click", function () {
    if (sidebar.style.width === "260px") {
        sidebar.style.width = "0px";
    } else {
        sidebar.style.width = "260px";
    }
});
closeTab.addEventListener("click", function () {
    if (sidebar.style.width === "260px") {
        sidebar.style.width = "0px";
    } else {
        sidebar.style.width = "260px";
    }
});

// document.getElementById("inputSearch").addEventListener("input", function () {
//     this.form.submit();
// });


// // handle filter keyword in book page
// const input = document.getElementById("inputSearch");
// const table = document.getElementById("bookTable");
// const rows = table.getElementsByTagName("tr");

// input.addEventListener("input", function () {
//     const keyword = this.value.toLowerCase();

//     // loop setiap baris kecuali thead
//     for (let i = 1; i < rows.length; i++) {
//         const titleCell = rows[i].querySelector(".book-title");
//         if (titleCell) {
//             const titleText = titleCell.textContent.toLowerCase();
//             rows[i].style.display = titleText.includes(keyword) ? "" : "none";
//         }
//     }
// });
