<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('compte'); ?></h3>
    </div>

    <form id="frm_compte" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-md-4 control-label"><?php echo $this->lang->line('classe'); ?></label>
            <div class="col-md-8 controls">
                <select onchange="compte_filter_byparent()" id="ncp_classe" name="classe" placeholder="<?php echo $this->lang->line("classe"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $classe->getSelectOption("classe", $compte->idClasse); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label"><?php echo $this->lang->line('compteratache'); ?></label>
            <div class="col-md-8 controls">
                <select id="ncp_compte_parent" name="compte" placeholder="<?php echo $this->lang->line("compte"); ?>" class="width-100">
                    <option></option>
                    <?php $rscompte->getSelectOption("compte", $compte->idParent,array('idClasse')); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label"><?php echo $this->lang->line("numero"); ?></label>
            <div class="col-md-8 controls">
                <input value="<?php echo $compte->numero ?>" class="validate[required, maxSize[32], funcCall[validate_numero_compte]]" type="text" id="compte_numero" name="numero" placeholder="<?php echo $this->lang->line("numero"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label"><?php echo $this->lang->line("intitule"); ?></label>
            <div class="col-md-8 controls">
                <input value="<?php echo $compte->intitule ?>" class="validate[required, maxSize[128]]" type="text" id="compte_intitule" name="intitulle" placeholder="<?php echo $this->lang->line("intitule"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"></label>
            <div class="col-sm-7 controls">
                <div class="vd_checkbox checkbox-success">
                    <input <?php echo ($compte->repportNouveau) ? 'checked':'' ?> value="1" id="reportnouveau" type="checkbox">
                    <label for="reportnouveau"><?php echo $this->lang->line("reportnouveau"); ?></label>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#ncp_classe, #ncp_compte_parent").select2({allowClear:true});
        clear_select2error();
    });
    
    function validate_numero_compte() {
        if ($('#compte_numero').length) {
            if (ajax_validate_numero_compte() == 'exist') {
                return '<?php echo $this->lang->line('num_cmpt_existe'); ?>';
            }
        }
    }
    
    function compte_filter_byparent(){
        var classe = $('#ncp_classe').val();
        $('#ncp_compte_parent').select2('val','');
        $('#ncp_compte_parent option').each(function(){
            if($(this).attr('data-idclasse')==classe){
                $(this).removeClass('hide');
            }else{
                $(this).addClass('hide');
            }
        });
    }

    function ajax_validate_numero_compte() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                id: '<?php echo $compte->id ?>',
                numero: $("#compte_numero").val()
            },
            url: "<?php echo base_url() . 'comptabilite/compte_validate'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }

    function compte_conf_update() {
        if ($("#frm_compte").validationEngine("validate")) {
            confirmbox("compte_update()");
        }
    }

    function compte_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $compte->id ?>',
                classe: $("#ncp_classe").val(),
                compte_parent: $("#ncp_compte_parent").val(),
                numero: $("#compte_numero").val(),
                intitule: $("#compte_intitule").val(),
                repportNouveau: ($('#reportnouveau').prop('checked')) ? '1':'0'
            },
            url: "<?php echo base_url() . "comptabilite/compte_update"; ?>",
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
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }




</script>