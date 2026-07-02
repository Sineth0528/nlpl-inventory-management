$(document).ready(function () {
    $('#example').DataTable({
        "bFilter": false, //this is search
        "pageLength": 10, //this is page length
        "ordering": false, //this is order
        "dom": 'frtip' //this is entrie
    }
    );
});