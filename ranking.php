<table id="table3"
    data-search="true"
    data-show-columns="true"
    data-filter-control="true"
    data-show-search-clear-button="true"
    data-show-export="true"
    data-export-data-type="all"
    data-pagination="true"
    data-page-size="50"
    data-sortable="true"
    data-sort-name="school_year"
    data-sort-order="desc">
    <thead>
        <tr class="table-active text-center">
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="graduate" data-filter-control="input">高中職名稱</th>
            <th data-field="total" data-sortable="true" data-filter-control="input" data-sortable="true">人數</th>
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
        var $table = $('#table3');
        fetch('php/ranking.php')
            .then(response => response.json())
            .then(data => {
                $table.bootstrapTable({
                    data: data,
                    exportOptions: {
                        fileName: function () {
                            return '生源前50高中學校';
                        },
                        onCellData: DoCellData
                    },
                    columns: [
                        {
                            field: 'school_year',
                            title: '學年度',
                        },
                        {
                            field: 'graduate',
                            title: '高中職名稱',
                            formatter: function(value, row, index) {
                                return `<a class="text-primary" style="cursor: pointer;" onclick="navigatorToSchool('${value}')">${value}</a>`;
                            }
                        },
                        {
                            field: 'total',
                            title: '人數',
                        }
                    ]
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

    function navigatorToSchool(school) {
        localStorage.setItem("activeListId", "studentSummaryList");
        $("#studentSummaryList").addClass("show active");
        $("#vc4").addClass("show active");
        $("#rankingList").removeClass("show active");
        $("#vc3").removeClass("show active");
        var $inputElement = $('#studentSummaryTable .form-control.bootstrap-table-filter-control-graduate.search-input');
        $inputElement.val(school);
        $inputElement.trigger('keyup');
    }
</script>
