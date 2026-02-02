function liveSearch(value) {
    if (value.length == 0) {
        document.getElementById("searchResult").innerHTML = "";
        return;
    }

    fetch("ajax_search.php?q=" + encodeURIComponent(value))
        .then(res => res.text())
        .then(data => {
            document.getElementById("searchResult").innerHTML = data;
        });
}
