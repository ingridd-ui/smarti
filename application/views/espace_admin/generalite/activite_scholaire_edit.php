<link href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>

<div id="staff_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line("activtscholaire"); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form role="form" action="#" data-currentStep="1" id="form_activite_scholaire" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li id="li_activite_generalite" class="active"><a data-toggle="tab" href="#activite_generalite"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li id="li_activite_memo"><a data-toggle="tab" href="#activite_memo"><?php echo $this->lang->line('memo'); ?></a></li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="activite_generalite" class="tab-pane active">
                <div class="row">
                    <div class="col-xs-7 col-sm-7 col-md-7">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("title"); ?></label>
                            <div class="col-sm-7 controls">
                                <input  id="title" value="<?php echo $rsActivitescholaire->titre; ?>"  name="title" type="text" placeholder="<?php echo $this->lang->line("title"); ?>" class="validate[required,maxSize[32]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('datedebut'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="datedebut" name="datedebut" value="<?php echo gl_format_date($rsActivitescholaire->datedebut); ?>" class="datepicker no-bd validate[required, funcCall[fctcheckanuelleperiiode]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('datefin'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="datefin" name="datefin" value="<?php echo gl_format_date($rsActivitescholaire->datefin); ?>" class="datepicker no-bd validate[required, funcCall[fctcheckanuelleperiiode]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('montant'); ?></label>
                            <div class="col-sm-7 controls">
                                <input  id="montant"   name="montant" value="<?php echo gl_format_number($rsActivitescholaire->montant) ?>" type="text" placeholder="<?php echo $this->lang->line("montant"); ?>" class="ar validate[required]">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div id="activite_memo" class="tab-pane">
                <textarea id="activite_memo_content" class="width-100 form-control" style="height:220px;"  rows="30" placeholder="<?php echo $this->lang->line('memo'); ?>"><?php echo $rsActivitescholaire->memo; ?></textarea> 
            </div>

        </div>

    </form>
</div>
<script type="text/javascript">

    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $('#activite_memo_content').wysihtml5();

        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });

    function fctcheckanuelleperiiode() {
        var res = dateCompare($("#datedebut").val(), $("#datefin").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }

    function confupdaterecord_activitescholaire(me) {
        var a = $("#form_activite_scholaire").validationEngine("validate");
        if (a) {
            confirmbox("update_new_activite_scholaire('" + $(me).attr("id") + "')");
        }
    }

    function update_new_activite_scholaire(me) {
        try {
            wait();
            $("#" + me).button("loading");
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/activite_scholaire_update",
                data: {
                    target: "<?php echo $rsActivitescholaire->id; ?>",
                    titre: $("#title").val(),
                    datedebut: $("#datedebut").val(),
                    datefin: $("#datefin").val(),
                    montant: accounting.unformat($("#montant").val()),
                    memo: $("#activite_memo_content").val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        closepopupform();
                        ajaxview('<?php echo base_url(); ?>generalite/activite_scholaire_list');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

</script>