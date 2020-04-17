<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line("gestionlivre"); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_livre" role="form" action="#" class="form-horizontal">
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="chargscho_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("reference"); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $livre->id; ?>"  name="id" type="hidden">
                                <input value="<?php echo $livre->reference; ?>" class="validate[required]" type="text" id="livre_reference" name="reference" placeholder="<?php echo $this->lang->line("reference"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("titre"); ?></label>
                            <div class="col-md-8 controls">
                                <textarea class="validate[required]" id="livren_titre"  name="titre" placeholder="<?php echo $this->lang->line("titre"); ?>"><?php echo $livre->titre; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("auteurs"); ?></label>
                            <div class="col-md-8 controls">
                                <textarea id="livren_auteur" name="auteurs" placeholder="<?php echo $this->lang->line("auteurs"); ?>"><?php echo $livre->auteurs; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('categorie'); ?></label>
                            <div class="col-md-8 controls">
                                <select id="livre_categorie" name="categorie" placeholder="<?php echo $this->lang->line("categorie"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsCategorie->getSelectOption("libelle", $livre->idCategorie); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('emplacement'); ?></label>
                            <div class="col-md-8 controls">
                                <select id="livre_emplacement" name="emplacement" placeholder="<?php echo $this->lang->line("emplacement"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsEmplacement->getSelectOption("libelle", $livre->idEmplacement); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div  class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("editeur"); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $livre->reference; ?>" type="text" id="livre_editeur" name="editeur" placeholder="<?php echo $this->lang->line("editeur"); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("qtedispo"); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $livre->qte; ?>" type="text" placeholder="<?php echo $this->lang->line("qtedispo"); ?>">
                            </div>
                        </div>
                        <div id="row_document_electro" class="form-group <?php echo ($livre->document_electro == '') ? '' : 'hide' ?>">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("documentelectronique"); ?></label>
                            <div class="col-md-8 controls">
                                <input type="file" id="livre_documentelectronique" name="myfile" />
                            </div>
                        </div>
                        <?php
                        if ($livre->document_electro !== '') {
                            ?>
                        <div id="row_del_documentelectronique" class="form-group">
                                <label class="col-md-4 control-label"><?php echo $this->lang->line("documentelectronique"); ?></label>
                                <div class="col-md-8 controls">
                                    <button onclick="conf_livre_del_documentelectronique()" type="button" class="btn btn-danger"><i class="fa fa-trash-o"></i> <?php echo $this->lang->line("delete"); ?></button>
                                </div>
                            </div>
                        <?php } ?>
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
        $("#frm_livre select").select2({allowClear: true});
        clear_select2error();
    });
    
    function conf_livre_del_documentelectronique() {
        confirmbox("livre_del_documentelectronique()");
    }

    function livre_del_documentelectronique() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $livre->id ?>',
                fname: '<?php echo $livre->document_electro ?>',
            },
            url: "<?php echo base_url() . "bibliotheque/livre_document_electronique_delete"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            $('#row_del_documentelectronique').addClass('hide');
                            $('#row_document_electro').removeClass('hide');
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }
    
    function conf_livre_update() {
        if ($("#frm_livre").validationEngine("validate")) {
            confirmbox("livre_update()");
        }
    }

    function livre_update() {
        var avatarForm = $("#frm_livre");
        data = new FormData(avatarForm[0]);
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>bibliotheque/livre_update",
                type: "post",
                async: false,
                data: data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if ($.trim(result.status) == 'success') {
                        closepopupform();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>bibliotheque/livre');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            closepopupform();
            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
        }
    }


</script>