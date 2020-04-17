<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 10px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('categorieemploye'); ?></h3>
    </div>

    <form id="frm_record" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($recordID)) ? $recordID : ""; ?>" />
        <div class="row">
            <div class="col-xs-6 col-sm-4">
                <label class="control-label"><?php echo $this->lang->line("description"); ?></label>
                <div class="controls">
                    <input class="validate[required,funcCall[categ_validatedescription], maxSize[32]]" data-oldvalue="<?php echo (isset($description)) ? $description : ""; ?>" value="<?php echo (isset($description)) ? $description : ""; ?>" type="text" id="paradescription" name="paradescription" placeholder="<?php echo $this->lang->line("description"); ?>">
                </div>
            </div>
        </div>

        <div style="margin-top: 10px;" class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line("checkallelementsal"); ?></h3>
            </div>
            <div style="padding: 0px; margin-top: 10px;" class="panel-body table-responsive">
                <table id="dt_list_element" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('description'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('montant'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <input disabled  type="checkbox" />
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $n = 0;
                        if ($dsElement) {
                            if (isset($rsCateg_element) && $rsCateg_element->numberRecord > 0) {
                                foreach ($dsElement as $row) {
                                    $chec = "";
                                    $coef_td = "";
                                    $find = $rsCateg_element->findRecords("idElement", $row->id);
                                    $v = '';
                                    $disabled = 'disabled';
                                    if (sizeof($find) > 0) {
                                        $chec = "checked='checked'";
                                        $disabled ='';
                                        $v = $rsCateg_element->getFieldValue("montant", $find[0]);
                                    }
                                    ?>
                                    <tr>
                                        <td class="ac"><?php echo ++$n; ?></td>
                                        <td><?php echo $row->description; ?></td>
                                        <td class="ar"><input <?php echo $disabled; ?> value="<?php echo gl_format_number($v); ?>" class="valeur ar" type="text" /></td>
                                        <td class="ac">
                                            <input <?php echo $chec; ?> value="<?php echo $v; ?>" data-id="<?php echo $row->id; ?>" onclick="categ_activate_or_unactivate(this)" type="checkbox" />
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                foreach ($dsElement as $row) {
                                    ?>
                                    <tr>
                                        <td class="ac"><?php echo ++$n; ?></td>
                                        <td><?php echo $row->description; ?></td>
                                        <td><input class="valeur" disabled type="text" /></td>
                                        <td class="ac">
                                            <input data-id="<?php echo $row->id; ?>" onclick="categ_activate_or_unactivate(this)" type="checkbox" />
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_list_element").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language');
                        ;
                        ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 25, 50, 100],
            "sPaginationType": "full_numbers"
        });
        $("#dt_list_element select").select2();
    });

    function conf_update_categ_element() {
        if ($("#frm_record").validationEngine("validate")) {
            if (get_selected_element()) {
                confirmbox("update_categ_element()");
            }
        }
    }

    function update_categ_element() {
        $.ajax({
            type: "POST",
            data: {
                id: $("#recordID").val(),
                description: $("#paradescription").val(),
                element: get_selected_element()
            },
            url: "<?php echo base_url() . "resourcehumaine/categorie_employe_update"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/categorie_employe');
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jserrcategorieemployeexist'); ?>", null, "warning");
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }

    function ajax_categ_validatedescription() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('categorie_employe') ?>",
                value: $("#paradescription").val(),
                code: $("#recordID").val()
            },
            url: "<?php echo base_url() . 'resourcehumaine/validateDescription'; ?>",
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

    function categ_validatedescription() {
        if (ajax_categ_validatedescription() == "exist") {
            return "<?php echo $this->lang->line('duplicationnotallowed'); ?>";
        }
    }

    function conf_categ_Savenewrecord() {
        if ($("#frm_record").validationEngine("validate")) {
            if (get_selected_element()) {
                confirmbox("save_new_categorie()");
            }
        }
    }

    function save_new_categorie() {

        $.ajax({
            type: "POST",
            data: {
                description: $("#paradescription").val(),
                element: get_selected_element()
            },
            url: "<?php echo base_url() . "resourcehumaine/categorie_employe_save"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/categorie_employe');
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jserrcategorieemployeexist'); ?>", null, "warning");
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    // msgbox();
                }
            }
        });
    }

    function categ_activate_or_unactivate(me) {
        var tr = $(me).parents('tr');
        if ($(me).is(":checked")) {
            $(tr).find(".valeur").prop('disabled', false).focus();
        } else {
            $(tr).find(".valeur").prop('disabled', true).val('');
        }
    }

    function validate_coef(me) {
        return $(me).validationEngine("validate");
    }

    function get_selected_element() {
        var oTable = $("#dt_list_element").DataTable(),
                valide_element = true,
                firstime = true, element = '[';

        $(oTable.rows().nodes()).find(':checkbox').each(function () {
            if ($(this).is(":checked")) {
                var str = '';
                if (firstime) {
                    firstime = false;
                    str = ''
                } else {
                    firstime = false;
                    str = ','
                }
                var tr = $(this).parents('tr'),
                        val = accounting.unformat($(tr).find(".valeur").val());

                element += str + '{"element":"' + $(this).attr('data-id') + '","valeur":"' + val + '"}';
            }
        });
        element += ']';

        return element;
    }

    function categ_showCheckedElement(me) {
        try {
            if ($(me).is(":checked")) {
                var oTable = $("#dt_list_element").DataTable();
                oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    if (!$(this).is(':checked')) {
                        $(this).parents('tr').attr("style", "display:none");
                    } else {
                        $(this).parents('tr').attr("style", "");
                    }
                });
            } else {
                var oTable = $("#dt_list_element").DataTable();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    $(this).parents('tr').attr("style", "");
                });
            }
            oTable.page.len(5).draw();
        } catch (err) {
        }
    }




</script>