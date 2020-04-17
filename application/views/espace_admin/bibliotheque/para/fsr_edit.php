<div id="produit_form" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('fournisseur'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_fournisseur" role="form" method="post" class="form-horizontal">
        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="tab_fsr_detail" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('nom'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->nom; ?>" placeholder="<?php echo $this->lang->line('nom'); ?>" id="fsr_nom" name="fsr_nom"  class="validate[required, maxSize[64], funcCall[fsr_check_if_exist]]" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('numreg'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->numReg; ?>" placeholder="<?php echo $this->lang->line('numreg'); ?>" id="fsr_numreg" name="fsr_numreg"  class="validate[maxSize[16]]" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('numrccm'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->rccm; ?>" placeholder="<?php echo $this->lang->line('numrccm'); ?>" id="fsr_numrccm" name="fsr_numrccm"  class="validate[maxSize[16]]" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->tel; ?>" placeholder="<?php echo $this->lang->line('tel'); ?>" id="fsr_tel" name="fsr_tel"  class="validate[maxSize[32]]" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->email; ?>" placeholder="<?php echo $this->lang->line('email'); ?>" id="fsr_email" name="fsr_email"  class="validate[custom[email], maxSize[128]]" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('bp'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->bp; ?>" placeholder="<?php echo $this->lang->line('bp'); ?>" id="fsr_bp" name="fsr_bp"  class="validate[maxSize[8]]" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('ville'); ?></label>
                            <div class="col-sm-8 controls">
                                <input value="<?php echo $fsr->ville; ?>" placeholder="<?php echo $this->lang->line('ville'); ?>" id="fsr_ville" name="fsr_ville"  class="validate[required, maxSize[32]]" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('adresse'); ?></label>
                            <div class="col-sm-8 controls">
                                <textarea id="clt_adresse" name="clt_adresse" class="validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('adresse'); ?>"><?php echo $fsr->adresse ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    function fsr_check_if_exist() {
        if (fsr_ajax_check_if_exist() == "exist") {
            return "<?php echo $this->lang->line('recordexist'); ?>";
        }
    }

    function fsr_ajax_check_if_exist() {
        var re = "";
        wait();
        $.ajax({
            type: "POST",
            async: false,
            data: {
                id:"<?php echo $fsr->id; ?>",
                value: $("#fsr_nom").val()
            },
            url: "<?php echo base_url() . 'bibliotheque/fournisseur_check_if_exist'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                }
            }
        });
        return re;
    }
    
    function fsr_conf_update(){
        if ($("#frm_fournisseur").validationEngine("validate")) {
            confirmbox("fournisseur_update()");
        }
    }
    
    function fournisseur_update(){
        $.ajax({
            type: "POST",
            data: {
                id:"<?php echo $fsr->id; ?>",
                nom: $("#fsr_nom").val(),
                numreg: $("#fsr_numreg").val(),
                rccm: $("#fsr_numrccm").val(),
                tel: $("#fsr_tel").val(),
                bp: $("#fsr_bp").val(),
                email: $("#fsr_email").val(),
                ville: $("#fsr_ville").val(),
                adresse: $("#clt_adresse").val()
            },
            url: "<?php echo base_url() . "bibliotheque/fournisseur_update"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

</script>