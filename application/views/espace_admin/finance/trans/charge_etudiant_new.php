<div id="staff_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line("newchindi"); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_charge_etudiant" role="form" action="#" class="form-horizontal">
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="chargscho_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="ncclear_etudiant()" id="nche_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-8 controls">
                                <select onchange="ncclear_etudiant()" id="nche_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description", $niveau); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><a  onclick="get_liste_etudiant()" class="btn-link"><?php echo $this->lang->line("etudiant"); ?> <i class="fa fa-search"></i></a></label>
                            <div class="col-md-8 controls">
                                <select onchange="nche_displays_details()" placeholder="<?php echo $this->lang->line("etudiant"); ?>" name="etudiant" id="nche_etudiant" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled id="nche_tel" placeholder="<?php echo $this->lang->line('tel'); ?>" type="text" class="">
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
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('typecharge'); ?></label>
                            <div class="col-md-9 controls">
                                <select id="nche_typecharge" name="typecharge" placeholder="<?php echo $this->lang->line("typecharge"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rstype->getSelectOption("libelle", $type); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line("date"); ?></label>
                            <div class="col-md-9 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo date('d/m/Y') ?>" id="nche_date" name="date" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo $this->lang->line('montant'); ?></label>
                            <div class="col-md-9 controls">
                                <input id="nche_montant" placeholder="0.00" name="montant" type="text" class="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <div class="col-md-12 controls">
                                <textarea id="nche_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" rows="5"></textarea>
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
        $("#frm_charge_etudiant select").select2({allowClear: true});
        clear_select2error();
    });

    function ncclear_etudiant() {
        $('#nche_etudiant').empty()
        nche_displays_details();
    }
    
    function nche_displays_details(){
        if($('#nche_etudiant').val()>0){
            $('#che_imgpreviewcontenair img').attr('src', '<?php echo base_url() ?>dbfiles/etudiant_profile/'+$('#nche_etudiant option:selected').attr('data-picture'));
            $('#nche_tel').val($('#nche_etudiant option:selected').attr('data-tel'));
        }else {
            $('#che_imgpreviewcontenair img').attr('src', '');
            $('#nche_tel').val('');
        }
    }

    function get_liste_etudiant() {
        $('#nche_etudiant').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: '<?php echo $annee->id ?>',
                filiere: $("#nche_filiere").val(),
                niveau: $("#nche_niveau").val()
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
                        opt = opt + '<option data-tel="' + result.records[i].tel + '" data-picture="' + result.records[i].picture + '" value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                    }
                    $('#nche_etudiant').append(opt);
                }
            }
        });
    }
    
    function conf_save_charge() {
        if ($("#frm_charge_etudiant").validationEngine("validate")) {
            confirmbox("save_charge()");
        }
    }

    function save_charge() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: '<?php echo $annee->id ?>',
                filiere: $('#nche_filiere').val(),
                niveau: $("#nche_niveau").val(),
                etudiant: $("#nche_etudiant").val(),
                type: $("#nche_typecharge").val(),
                date: $("#nche_date").val(),
                remarque: $("#nche_remarque").val(),
                montant: accounting.unformat($("#nche_montant").val())
            },
            url: "<?php echo base_url() . "finance/charge_etudiant_save"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/charge_etudiant');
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