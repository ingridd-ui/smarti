<h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('importercompte'); ?>
    </h1>
<div class="row">
    <div class="col-md-12">
        <div class="panel widget">
            <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
                <h3 class="panel-title"> <span class="menu-icon"> 
                        <i class="fa fa-puzzle-piece"></i> 
                    </span><?php echo $this->lang->line('listecompte'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/compte_list')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div style="padding-top: 10px;" class="panel-body-list table-responsive">
                <table  class="table table-hover" id="datatable_xls_content">
                    <?php echo $table_content; ?>
                </table>
                <div class="panel-footer ar">
                    <button id="btn_para_new_record_01" data-totalrecord="" onclick="conf_save_upload_data()" class="btn btn-sm btn-primary"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var data = '{"rs":[';
    jQuery(document).ready(function ($) {
        setTimeout(function () {

            $("#datatable_xls_content tbody tr").each(function () {
                if ($(this).find("td:eq(0)").text() == "" || $(this).find("td:eq(2)").text() =='' || $(this).find("td:eq(3)").text() =='') {
                    $(this).remove();
                } else {
                    data += '{"classe":"' + $(this).find("td:eq(0)").text() +
                            '","compteParent":"' + $(this).find("td:eq(1)").text() +
                            '","numero":"' + $(this).find("td:eq(2)").text() +
                            '","intitule":"' + $(this).find("td:eq(3)").text() +
                            '","reportNouveau":"' + $(this).find("td:eq(4)").text() + '"},'
                    ;
                }
            });

            data = rtrim(data, ',') + ']}';

            var oTable = $("#datatable_xls_content").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 100,
                "aLengthMenu": [10, 25, 50, 100, 200, 1000]
            });
        });
    }, 3000);
    function conf_save_upload_data() {
        confirmbox("save_upload_data()");
    }

    function save_upload_data() {
        try {
            wait('body',30);
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>comptabilite/compte_import_save",
                data: {
                    compte: data
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>comptabilite/compte_list');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });

        } catch (err) {
            unwait();
        }
    }


</script>
