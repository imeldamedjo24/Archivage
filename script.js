document.getElementById("searchInput").addEventListener("input", function () {
    const search = this.value;
    const type = document.querySelector("select[name='type']").value;
    const date = document.querySelector("input[name='date']").value;
    const xhr = new XMLHttpRequest();

    xhr.open("GET", `index.php?search=${encodeURIComponent(search)}&type=${encodeURIComponent(type)}&date=${encodeURIComponent(date)}`, true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const parser = new DOMParser();
            const htmlDoc = parser.parseFromString(xhr.responseText, "text/html");
            const newTable = htmlDoc.getElementById("docTable");
            document.getElementById("docTable").innerHTML = newTable.innerHTML;
        }
    };
    xhr.send();
});
