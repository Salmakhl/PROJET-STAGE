$(document).ready(function() {
    var table = $('#datatable');
    
    if (table.length) {  // Vérifie si le tableau existe
        console.log("DataTable initialisation...");
        
        if ($.fn.DataTable.isDataTable(table)) {
            table.DataTable().destroy(); 
        }
        
        table.DataTable({
            'paging': true,
            'searching': true,
            'ordering': true,
            'info': true
        });
    } else {
        console.warn("Aucun tableau #datatable trouvé !");
    }
});
