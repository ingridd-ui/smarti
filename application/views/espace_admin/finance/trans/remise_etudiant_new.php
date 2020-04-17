<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('remiseetudiant'); ?></h3>
    </div>
    <form id="frm_remise_etudiant"  role="form" action="#" class="form-horizontal">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-3 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                    <div class="col-md-9 controls">
                        <select onchange="nrme_clear_etudiant()" id="nrme_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsfiliere->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                    <div class="col-md-9 controls">
                        <select onchange="nrme_clear_etudiant()" id="nrme_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsniveau->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label"><a  onclick="get_liste_etudiant()" class="btn-link"><?php echo $this->lang->line("etudiant"); ?> <i class="fa fa-search"></i></a></label>
                    <div class="col-md-9 controls">
                        <select placeholder="<?php echo $this->lang->line("etudiant"); ?>" name="etudiant" id="nrme_etudiant" class="validate[required] width-100">
                            <option></option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label"><?php echo $this->lang->line("date"); ?></label>
                    <div class="col-md-9 controls">
                        <div class="input-group input-border"> 
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input value="<?php echo date('d/m/Y') ?>" id="nrme_date" name="date" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-3 control-label"><?php echo $this->lang->line('description'); ?></label>
                    <div class="col-md-9 controls">
                        <textarea id="nrme_description" name="description" class="validate[required]" placeholder="<?php echo $this->lang->line('description'); ?>" rows="4"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label"><?php echo $this->lang->line('montant'); ?></label>
                    <div class="col-md-9 controls">
                        <input id="nrme_montant" name="montant" type="text" class="validate[required]" placeholder="0.00"/>
                    </div>
                </div>
            </div>
        </div>


    </form>
</div>
<script type="text/javascript">
    var ajax_file_data = null;

    jQuery(document).ready(function ($) {
        $("#nrme_filiere, #nrme_niveau, #nrme_etudiant").select2();
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });

    function nrme_clear_etudiant() {
        $('#nrme_etudiant').empty()
    }

    function get_liste_etudiant() {
        $('#nrme_etudiant').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: '<?php echo $annee->id ?>',
                filiere: $("#nrme_filiere").val(),
                niveau: $("#nrme_niveau").val()
            },
            url: "<?php echo base_url() ?>finance/etudiant_get_list",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                    }
                    $('#nrme_etudiant').append(opt);
                }
            }
        });
    }

    function conf_save_remise() {
        if ($("#frm_remise_etudiant").validationEngine("validate")) {
            confirmbox("save_remise()");
        }
    }

    function save_remise() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: '<?php echo $annee->id ?>',
                filiere: $('#nrme_filiere').val(),
                niveau: $("#nrme_niveau").val(),
                etudiant: $("#nrme_etudiant").val(),
                date: $("#nrme_date").val(),
                description: $("#nrme_description").val(),
                montant: accounting.unformat($("#nrme_montant").val())
            },
            url: "<?php echo base_url() . "finance/remise_etudiant_save"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/remise_etudiant');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    $("#btnUpdate").button("reset");
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }

</script>