// FILTER SHIFT PETUGAS
document.getElementById("filterShift").addEventListener("change", function () {
    let val = this.value;

    document.querySelectorAll(".row-data").forEach((row) => {
        let s = row.getAttribute("data-shift");
        row.style.display = !val || val === s ? "" : "none";
    });
});

function printSection(id) {
    let content = document.getElementById(id).innerHTML;
    let win = window.open("", "", "width=900,height=700");

    win.document.write(`
        <html>
        <head>
            <title>Print</title>
            <style>
                body { font-family: Arial; }

                table {
                    width:100%;
                    border-collapse: collapse;
                }

                th, td {
                    border:1px solid #ddd;
                    padding:10px;
                    text-align:center;
                }

                th {
                    background:#6f42c1;
                    color:white;
                }

                /* 🔥 INI YANG PENTING */
                th:last-child,
                td:last-child {
                    display: none;
                }

            </style>
        </head>
        <body>${content}</body>
        </html>
    `);

    win.document.close();
    win.print();
}