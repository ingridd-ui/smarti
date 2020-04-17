<div id="new_timetable_form" style="padding: 0; border: 0; box-shadow: none; margin: 0; min-height: 500px;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-envelope"></i> 
            </span><?php echo $this->lang->line('MESSAGERIE'); ?> / <?php echo $this->lang->line("contacts"); ?>
        </h3>
        <div class="vd_panel-menu">
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_profAbs" role="form" action="#" class="form-horizontal">
        <div class="row">
            <div class="col-sm-4">
                <select id="sendto_contact_source" name="sendto_contact_source" placeholder="<?php echo $this->lang->line('source'); ?>" class="width-100 validate[required]">
                    <option></option>
                    <option value="mescontact"><?php echo $this->lang->line("mescontact"); ?></option>
                    <option value="eleve"><?php echo $this->lang->line("eleve"); ?></option>
                    <option value="parenteleve"><?php echo $this->lang->line("parenteleve"); ?></option>
                    <option value="financelevenonajour"><?php echo $this->lang->line("financelevenonajour"); ?></option>
                    <option value="prof"><?php echo $this->lang->line("prof"); ?></option>
                </select>
            </div>
            <div class="col-sm-4">
                <select id="sendto_classe" name="sendto_classe" placeholder="<?php echo $this->lang->line('classe'); ?>" class="width-100 validate[required]">
                    <option></option>
                    <?php $rsClasse->getSelectOption("description"); ?>
                </select>
            </div>
            <div class="col-sm-1">
                <a href="javascript:" onclick="sendto_get_contact_list(this)" class="btn btn-sm btn-primary"><i class="fa fa-search"></i></a>
            </div>
            <div class="col-sm-1 fr">
                <a href="javascript:" onclick="set_send_email_list()" class="btn btn-sm btn-success"><i class="fa fa-check"></i></a>
            </div>
        </div>
        <hr/>
        <div class="row">
            <div class="col-sm-12">
                <table id="sendto_list_contact" data-current-target="" class="table table-hover" >
                    <thead>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('email'); ?></th>
                        <th class="ac"><input type="checkbox"  /></th>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </form>



</div>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#sendto_contact_source, #sendto_classe").select2({allowClear: true});
        var oTable = $("#sendto_list_contact").dataTable({
            "language": {
                "url": "<?php echo base_url(); ?>public/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 7,
            "aLengthMenu": [7, 10, 25, 50, 100],
            "sPaginationType": "full_numbers", "aoColumns":
                    [
                        null,
                        null,
                        null,
                        {"bSortable": false}
                    ]
        });

    });

    function sendto_get_contact_list(me) {
        if(!$("#sendto_contact_source").val()){
            return false;
        }
        
        try {
            wait("body");
            var oTable = $("#sendto_list_contact").dataTable();
            oTable.fnClearTable();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/sendto_get_contact_list",
                data: {
                    source: $("#sendto_contact_source").val(),
                    classe : $("#sendto_classe").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var n = result.records.length, i = 0;
                        
                        for (i = 0; i < n; i++) {
                            var a = oTable.fnAddData([
                                '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                '<td>' + result.records[i].nompren + '</td>',
                                '<td>' + result.records[i].email + '</td>',
                                '<td><div class="ac width-100"><input type="checkbox" value="'+ result.records[i].email +'" /></div></td>'
                            ]);
                        }
                        unwait();
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("Code err : " +err, null, "error");
        }
    }
    
    function get_selected_email(){
         var oTable = $("#sendto_list_contact").DataTable();
        //oTable.page.len(1000).draw();

        var list_email = '';
        $(oTable.rows().nodes()).find(':checkbox').each(function () {
            if ($(this).is(":checked") && $(this).attr("value") !== 'undefined') {
                list_email += $(this).attr("value") + ' ' ;
            }
        });
        
        return rtrim(list_email,' ');
        
    }
    
    function set_send_email_list(){
        l = get_selected_email() + ' '+ $("#msg_send_to_email").val();
        $("#msg_send_to_email").val(trim(l,' '));
        closepopupform();
    }
    
   
</script>