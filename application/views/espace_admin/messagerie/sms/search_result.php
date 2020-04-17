<div class="table-responsive">
    <table class="table table-hover" id="dt_sms_search_result">
        <thead>
            <tr>
                <th class="ac">#</th>
                <th>
                    Nom & Prenom
                </th>
                <th>
                    Tel.
                </th>
                <th style="max-width: 50px;" class="ac">
                    <input onchange="sms_check_all(this)" type="checkbox"/>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($dataset) {
                $i = 1;
                foreach ($dataset as $row) {
                    ?>
                    <tr>
                        <td class="ac"><?php echo $i++ ?></td>
                        <td><?php echo $row->nompren; ?></td>
                        <td><input class="tel" type="text" data-value="<?php echo $row->tel ?>" disabled value="<?php echo $row->tel ?>" /></td>
                        <td class="ac">
                            <input onchange="select_or_unselect_row(this)" type="checkbox" />
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>

<script type="text/javascript">
    var ajax_import_file_data = null;
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_sms_search_result").dataTable({
                "language": {
                    "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
        }
    });
    function sms_check_all(me){
        if($(me).is(':checked')){
            var oTable = $("#dt_sms_search_result").DataTable();
            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                $(this).prop('checked',true);
                select_or_unselect_row(this)
            });
        }else{
            var oTable = $("#dt_sms_search_result").DataTable();
            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                $(this).prop('checked',false);
                select_or_unselect_row(this)
            });
        }
    }
 </script>