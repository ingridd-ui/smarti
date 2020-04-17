<div id="staff_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line("versementetudiant"); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_versement_etudiant" role="form" action="#" class="form-horizontal">
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="chargscho_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="ncclear_etudiant()" id="nver_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="ncclear_etudiant()" id="nver_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description", $niveau); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><a  onclick="get_liste_etudiant()" class="btn-link"><?php echo $this->lang->line("etudiant"); ?> <i class="fa fa-search"></i></a></label>
                            <div class="col-md-8 controls">
                                <select onchange="nver_displays_details()" placeholder="<?php echo $this->lang->line("etudiant"); ?>" name="etudiant" id="nver_etudiant" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('solde'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled id="nver_solde" placeholder="0.00" name="montant" type="text" class="">
                            </div>
                        </div>
                    </div>
                    <div  class="col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:">
                                <div id="che_imgpreviewcontenair" data-imgFolder = "" style="width: 175px; height: 175px; margin: 0; overflow: hidden;" class="thumbnail">
                                    <img  id="ch_ele_img" width="170px" height="170px"  alt="Image !!!" src="<?php if (isset($record) && $record->picture != "") echo base_url() . "public/db_pictures/staff_profile/" . $record->picture; ?>" />
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <hr/>
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numversement'); ?></label>
                            <div class="col-md-8 controls">
                                <input id="ve_formNo" name="formNo" style="width:58%;" class="validate[maxSize[16]]" type="text" value="VE/<?php echo date('Y') ?>/"/>
                                <input style="width:40%;" type="text" disabled="" placeholder="<?php echo $this->lang->line('autogene'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('methodepaie'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="nver_methodepaie_change()" id="nver_methodepaie" name="methodepaie" placeholder="<?php echo $this->lang->line("methodepaie"); ?>" class="validate[required] width-100">
                                    <?php $rsmethodepaie->getSelectOption("libelle"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('comptebank'); ?></label>
                            <div class="col-md-8 controls">
                                <select disabled onchange="ncclear_comptebank()" id="nver_compte" name="compte" placeholder="<?php echo $this->lang->line("comptebank"); ?>" class="width-100">
                                    <option></option>
                                    <?php $rsbank->getSelectOption("compte"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('montantverser'); ?></label>
                            <div class="col-md-8 controls">
                                <input id="nver_montant" placeholder="0.00" name="montant" type="text" class="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <div class="col-md-12 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo date('d/m/Y') ?>" id="nver_date" name="date" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12 controls">
                                <input disabled id="nver_reference" placeholder="<?php echo $this->lang->line('reference'); ?>" name="reference" type="text" class="">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12 controls">
                                <textarea style="height: 75px" id="nver_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#frm_versement_etudiant select").select2({allowClear: true});
        clear_select2error();
    });
    
    function nver_methodepaie_change(){
        if($('#nver_methodepaie').val()  > 1){
            $('#nver_reference').prop('disabled',false);
            $('#nver_compte').prop('disabled',false);
        } else {
            $('#nver_reference').prop('disabled',true);
            $('#nver_compte').prop('disabled',true);
        }
    }
    
    function ncclear_etudiant() {
        $('#nver_etudiant').empty()
        nver_displays_details();
    }
    
    function nver_displays_details(){
        if($('#nver_etudiant').val()>0){
            $('#che_imgpreviewcontenair img').attr('src', '<?php echo base_url() ?>dbfiles/etudiant_profile/'+$('#nver_etudiant option:selected').attr('data-picture'));
            $('#nver_solde').val(accounting.formatNumber($('#nver_etudiant option:selected').attr('data-solde'),2));
        }else {
            $('#che_imgpreviewcontenair img').attr('src', '');
            $('#nver_solde').val('');
        }
    }

    function get_liste_etudiant() {
        $('#nver_etudiant').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: '<?php echo $annee->id ?>',
                filiere: $("#nver_filiere").val(),
                niveau: $("#nver_niveau").val()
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
                        opt = opt + '<option data-solde="' + result.records[i].solde + '" data-tel="' + result.records[i].tel + '" data-picture="' + result.records[i].picture + '" value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                    }
                    $('#nver_etudiant').append(opt);
                }
            }
        });
    }
    
    function conf_save_versement() {
        if ($("#frm_versement_etudiant").validationEngine("validate")) {
            confirmbox("save_versement()");
        }
    }

    function save_versement() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: '<?php echo $annee->id ?>',
                filiere: $('#nver_filiere').val(),
                niveau: $("#nver_niveau").val(),
                etudiant: $("#nver_etudiant").val(),
                date: $("#nver_date").val(),
                remarque: $("#nver_remarque").val(),
                reference: $("#nver_reference").val(),
                methodepaie: $("#nver_methodepaie").val(),
                compte: $("#nver_compte").val(),
                formNo: $("#ve_formNo").val(),
                montant: accounting.unformat($("#nver_montant").val())
            },
            url: "<?php echo base_url() . "finance/versement_etudiant_save"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/versement_etudiant');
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