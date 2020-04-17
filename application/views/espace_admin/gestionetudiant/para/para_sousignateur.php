<form id="frm_jesoussigner" role="form" action="#" class="form-horizontal">
    <div id="sout_new_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-gear"></i> 
                </span><?php echo $this->lang->line('parameter'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
                <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="margin-bottom: 0px;" class="tab-content">
            <p class="mgbt-xs-20"><span>Je sousigné, </span>
                <input id="nom_directeur_etude" value="<?php echo $nom_directeur_etude ?>" class="input-border-btm width-60 vd_bd-red" placeholder="Saisir ici" type="text">
                <br/>
                <input id="titre_directeur_etude" value="<?php echo $titre_directeur_etude; ?>" class="input-border-btm width-50 vd_bd-red" placeholder="Saisir ici" type="text">
                <span>de </span><input id="etablissement_nom" value="<?php echo $etablissement_nom ?>" class="input-border-btm width-70 vd_bd-red" placeholder="Saisir ici" type="text"> <span>, atteste que l'étudiant(e) </span><span style="font-weight: bold;"> X Y </span> née le JJ/MM/AAA à ..., est inscrit(e) dans notre établissement au titre de l'année académique</span>
                <span style="font-weight: bold;">  AAAA-BBBB</span> sous le matricule <span style="font-weight:bold;">xxxx-yyy-zn</span>
                <br/>
                <br/>
                <span>En foi de quoi, la présente  attestation lui est délivrée pour servir et valoir ce que de droit</span>
                <br/>
                <br/>
                <input id="etablissement_location" value='<?php echo $etablissement_location ?>' class="input-border-btm width-30 vd_bd-red" placeholder="Saisir ici" type="text"><span> le, ...</span>
            </p>
        </div>
    </div>
</form>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });

    function jesoussigner_conf_save() {
        if ($("#frm_jesoussigner").validationEngine("validate")) {
            confirmbox("jesoussigner_save()");
        }
    }

    function jesoussigner_save() {
        $.ajax({
            type: "POST",
            data: {
                nom_directeur_etude: $('#nom_directeur_etude').val(),
                titre_directeur_etude: $('#titre_directeur_etude').val(),
                etablissement_nom: $('#etablissement_nom').val(),
                etablissement_location: $('#etablissement_location').val()
            },
            url: "<?php echo base_url() . "gestionetudiant/jesoussigner_save"; ?>",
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