<div id="sout_new_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('gestiondiplome'); ?></h3>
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
            <span>de </span><input id="etablissement_nom" value="<?php echo $etablissement_nom ?>" class="input-border-btm width-70 vd_bd-red" placeholder="Saisir ici" type="text"> <span>, atteste que l'étudiant(e) </span><span> .... </span><span>, inscrit(e) dans notre établissement au titre de l'année académique</span><span> ... </span>
            <span> en </span><span> ...</span> <span>, est <b>admissible<b/></span>
            <br/>
            <br/>
            <span>L'étudiant(e) sera déclaré(e) definitivement admis(e) après la soutenance de son mémoire.</span>
            <br/>
            <br/>
            <span>En foi de quoi, la présente  attestation d'admissibilité lui est délivrée pour servir et valoir ce que de droit</span>
            <br/>
            <br/>
            <input id="etablissement_location" value='<?php echo $etablissement_location ?>' class="input-border-btm width-30 vd_bd-red" placeholder="Saisir ici" type="text"><span> le, ...</span>
     </p>
    </div>
</div>
<style>
    #sout_new_form_salaire .tab-pane{
        min-height: 300px !important;
    }
</style>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var oTable = $("#dt_soutenance_jury").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 25, 50, 100],
            "sPaginationType": "full_numbers"
        });

        $("#frm_record_new_soutenance select").select2({allowClear: true});
        clear_select2error();

    });
    
   function conf_attestation_save_parameter(){
        confirmbox('attestation_save_parameter()');
   }

    function attestation_save_parameter() {
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    nom_directeur_etude: $('#nom_directeur_etude').val(),
                    titre_directeur_etude: $('#titre_directeur_etude').val(),
                    etablissement_nom: $('#etablissement_nom').val(),
                    etablissement_location: $('#etablissement_location').val()
                },
                url: "<?php echo base_url() ?>resultatscholaire/diplome_attestation_parameter_save",
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    closepopupform();
                    if (result && $.trim(result.status) =='success') {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    }else{
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
            alert(err);
        }
    }

</script>