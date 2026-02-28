<table id="studentSummaryTable" class="table" 
        data-pagination="true"
        data-search="true"
        data-show-columns="true"
        data-filter-control="true"
        data-show-search-clear-button="true"
        data-show-export="true" 
        data-export-data-type="all"
        data-sortable="true"
        data-sort-name="academy">
    <thead>
        <tr class="table-active text-center">
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="semester" data-filter-control="select" data-sortable="true">學期</th>
            <th data-field="graduate" data-filter-control="input" data-sortable="true">高中職名稱</th>
            <th data-field="admission_ep_pre">申請入學<br>防疫外加</th>
            <th data-field="admission_abor">申請入學<br>原住民</th>
            <th data-field="admission_bac">申請入學<br>學士班</th>
            <th data-field="admission_out">申請入學<br>離島生</th>
            <th data-field="admission_adv">學士班<br>指考</th>
            <th data-field="starplan_general">繁星推薦<br>一般考生</th>
            <th data-field="starplan_abor">繁星推薦<br>原住民</th>
            <th data-field="total">總計</th>
        </tr>
    </thead>
</table>

<script>
document.addEventListener('DOMContentLoaded', function() {
        var $table = $('#studentSummaryTable');
        fetch('php/studentinfo.php')
            .then(response => response.json())
            .then(data => {
                let newData = [];
                const schoolYears = [...new Set(data.map(item => item.school_year.trim()))];
                const semester = [...new Set(data.map(item => item.semester.trim()))];
                const schools = [...new Set(data.map(item => item.graduate.trim()))];
                schools.forEach(e => {
                    schoolYears.forEach(year => {
                        semester.forEach(semester => {
                            let admission_ep_pre = 0;
                            let admission_abor = 0;
                            let admission_bac = 0;
                            let admission_out = 0;
                            let admission_adv = 0;
                            let starplan_general = 0;
                            let starplan_abor = 0;
                            let total = 0;
                            filter = data.filter(d => d.school_year == year && d.semester == semester && d.graduate == e);
                            filter.forEach(f => {
                                admission_ep_pre += parseInt(f.admission_ep_pre);
                                admission_abor += parseInt(f.admission_abor);
                                admission_bac += parseInt(f.admission_bac);
                                admission_out += parseInt(f.admission_out);
                                admission_adv += parseInt(f.admission_adv);
                                starplan_general += parseInt(f.starplan_general);
                                starplan_abor += parseInt(f.starplan_abor);
                                total += parseInt(f.total);
                            })
                            newData.push({
                                school_year: year,
                                semester: semester,
                                graduate: e,
                                admission_ep_pre: admission_ep_pre,
                                admission_abor: admission_abor,
                                admission_bac: admission_bac,
                                admission_out: admission_out,
                                admission_adv: admission_adv,
                                starplan_general: starplan_general,
                                starplan_abor: starplan_abor,
                                total: total,
                            })
                        })
                    })
                })
                newData = newData.sort((a,b) => b.school_year - a.school_year);
                $table.bootstrapTable({
                    data: newData,
                    exportOptions: {
                        fileName: function () {
                            return '在校生入學管道生源彙總表';
                        },
                        onCellData: DoCellData
                    }
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });
        //下載提示
    $(document).on('click', '.export', function() {
        alert('表格下載中，請稍後');
    });
    });
</script>




