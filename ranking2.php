
<style>

#rankingTable2 thead th {
    vertical-align: top;
}

</style>

<table id="rankingTable2"
    data-search="true"
    data-show-columns="true"
    data-filter-control="true"
    data-show-search-clear-button="true"
    data-show-export="true"
    data-export-data-type="all"
    data-pagination="true"
    data-page-size="10"
    data-sortable="true"
    data-sort-name="school_year"
    data-sort-order="desc">
    <thead>
        <tr class="table-active text-center">
        </tr>
    </thead>
</table>

<script>
    // API Token 驗證
    /*const API_TOKEN = 'your_secure_token_123';
    
    $.ajaxSetup({
        headers: {
            'Authorization': 'Bearer ' + API_TOKEN
        }
    });*/

    document.addEventListener('DOMContentLoaded', function() {
        var $table = $('#rankingTable2');
        fetch('php/ranking.php')
            .then(response => response.json())
            .then(data => {
                const columns = [];
                const datas = [];
                const school_years = [...new Set(data.map(item => item.school_year.trim()))].sort((a,b) => a - b);
                
                let groups = data.reduce((acc, item) => {
                    if (!acc[item.school_year]) {
                        acc[item.school_year] = [];
                    }
                    acc[item.school_year].push(item);
                    return acc;
                }, {});

                let lengths = Object.values(groups).map(group => group.length);
                const max = Math.max(...lengths);

                school_years.forEach(year => {
                    columns.push({
                        field: year + 'school',
                        title: year + '生源高中名稱',
                        filterControl: 'input'
                    });
                    columns.push({
                        field: year + 'count',
                        title: '人數',
                    });
                })
                for(let i=0; i < max; i++){
                    let jsonData = {};

                    columns.forEach(item => {
                        jsonData[item.field] = '';
                    });
                    datas.push(jsonData);
                }
                school_years.forEach(year => {
                    let i = 0;
                    data.filter(f => f.school_year == year).map(d => {
                        datas[i][year + 'school'] = d.graduate.trim();
                        datas[i][year + 'count'] = d.total;
                        i++;
                    })
                })
                $table.bootstrapTable({
                    data: datas,
                    exportOptions: {
                        fileName: function () {
                            return '生源前50高中學校列表';
                        },
                        onCellData: DoCellData
                    },
                    columns: columns
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

</script>
