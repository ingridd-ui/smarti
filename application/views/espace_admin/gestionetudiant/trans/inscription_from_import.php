<div class="row">
    <div class="col-md-12">
        <div id="inscription_steps" data-target="00" class="panel widget">
            <div class="panel-heading vd_bg-grey">
                <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('insprocess'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription')" > <i class="fa fa-refresh"></i> </div>
                    <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('insprocess'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                    <div  data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div style="padding-top: 10px;" class="panel-body-list">
                <div class="table-responsive">
                    <table  class="table table-hover" id="datatable_xls_content">
                        <?php echo $table_content; ?>
                    </table>
                </div>
                <div class="panel-footer ar">
                    <button id="btn_para_new_record_01" data-totalrecord="" onclick="conf_save_new_inscription_from_upload()" class="btn btn-sm btn-primary"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var data = '[';
    jQuery(document).ready(function ($) {
        setTimeout(function () {
            $("#datatable_xls_content tbody tr").each(function () {
                if ($(this).find("td:eq(1)").text() == "" || $(this).find("td:eq(0)").text() == "9") {
                    $(this).remove();
                } else {
                    data += '{"matricule":"' + $(this).find("td:eq(0)").text() +
                            '","nom":"' + $(this).find("td:eq(1)").text() +
                            '","prenom":"' + $(this).find("td:eq(2)").text() +
                            '","sexe":"' + $(this).find("td:eq(3)").text() +
                            '","dateNaiss":"' + $(this).find("td:eq(4)").text() +
                            '","lieuNaiss":"' + $(this).find("td:eq(5)").text() +
                            '","nationalite":"' + $(this).find("td:eq(6)").text() +
                            '","tel":"' + $(this).find("td:eq(7)").text() +
                            '","email":"' + $(this).find("td:eq(8)").text() +
                            '","parent":"' + $(this).find("td:eq(9)").text() +
                            '","telParent":"' + $(this).find("td:eq(10)").text() +
                            '","filiere":"' + $(this).find("td:eq(11)").text() +
                            '","niveau":"' + $(this).find("td:eq(12)").text() + '"},';
                }
            });

            data = rtrim(data, ',') + ']';

            var oTable = $("#datatable_xls_content").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language');
                        ;
                        ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100]
            });
        });
    }, 3000);

//                        function get_data_frm_table(){
//                            var oTable = $("#datatable_xls_content").DataTable();
//                            otable.$("tr").each(function(){
//                                data += '{"nom":"'+ $(this).find("td:eq(0)").text() + 
//                                                '", "prenom":"'+ $(this).find("td:eq(1)").text() + 
//                                                '", "sexe":"'+ $(this).find("td:eq(2)").text() + 
//                                                '", "dateNaiss":"'+ $(this).find("td:eq(3)").text() + 
//                                                '", "lieuNaiss":"'+ $(this).find("td:eq(4)").text() + 
//                                                '", "tel":"'+ $(this).find("td:eq(5)").text() +
//                                                '", "email":"'+ $(this).find("td:eq(6)").text() + 
//                                                '", "parent":'+ $(this).find("td:eq(7)").text() + 
//                                                '"", "tel":"'+ $(this).find("td:eq(0)").text() + 
//                                                '", "classe":"'+ $(this).find("td:eq(0)").text() + '"}, ';
//                            });
//                            data = ltrim(data,',') + ']}';
//                        }

    function conf_save_new_inscription_from_upload() {
        confirmbox("save_new_inscription_from_upload()");
    }

    function save_new_inscription_from_upload() {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>gestionetudiant/etudiant_import_save_data",
                data: {
                    etudiant: data
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });


        } catch (err) {

        }
    }


</script>
