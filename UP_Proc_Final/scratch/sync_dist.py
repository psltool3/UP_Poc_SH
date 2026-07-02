import os
import shutil

# Copy structures/PC.php directly
print("Copying PC structure class...")
shutil.copyfile("pds_admin_p/structures/PC.php", "pds_district_p/structures/PC.php")

# Apply changes to pds_district_p/PC.php
print("Updating pds_district_p/PC.php...")
with open("pds_district_p/PC.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '<th style="font-size:15px">Paddy_Procurement</th>\n\t\t\t\t\t\t\t\t\t\t\t\t<th style="font-size:16px">Status</th>',
    '<th style="font-size:15px">Paddy_Procurement</th>\n\t\t\t\t\t\t\t\t\t\t\t\t<th style="font-size:15px">Revenue District</th>\n\t\t\t\t\t\t\t\t\t\t\t\t<th style="font-size:16px">Status</th>'
)
content = content.replace(
    '"<td>{$row[\'PC_Paddy\']}</td>".\n\t\t\t\t\t\t\t\t\t\t\t"<td>$status</td>".',
    '"<td>{$row[\'PC_Paddy\']}</td>".\n\t\t\t\t\t\t\t\t\t\t\t"<td>{$row[\'Revenue_District\']}</td>".\n\t\t\t\t\t\t\t\t\t\t\t"<td>$status</td>".'
)

with open("pds_district_p/PC.php", "w", encoding="utf-8") as f:
    f.write(content)

# Apply changes to pds_district_p/PCAdd.php
print("Updating pds_district_p/PCAdd.php...")
with open("pds_district_p/PCAdd.php", "r", encoding="utf-8") as f:
    content = f.read()

longitude_group = """\t\t\t\t\t\t\t\t\t\t\t<div class="form-group">
                                                <label class="col-md-3 control-label">Longitude of PC*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="longitude" name="longitude" required />
                                                    </div>
                                                    <span class="help-block">Longitude of PC</span>
                                                </div>
                                            </div>"""

new_longitude_group = longitude_group + """\n\t\t\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t<div class="form-group">
                                                <label class="col-md-3 control-label">Revenue District*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                         <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                         <input type="text" class="form-control" id="revenue_district" name="revenue_district" required />
                                                     </div>
                                                     <span class="help-block">Revenue District</span>
                                                 </div>
                                             </div>"""

content = content.replace(longitude_group, new_longitude_group)

js_val = """\t\t\tvar paddy = document.getElementById('paddy').value;
            var district = document.getElementById('district').value;
            //var pctype = document.getElementById('pctype').value;

            if (name === '' || latitude === '' || longitude === '' || id === '' || paddy === '' || district === '') {"""

new_js_val = """\t\t\tvar paddy = document.getElementById('paddy').value;
            var district = document.getElementById('district').value;
            var revenue_district = document.getElementById('revenue_district').value;
            //var pctype = document.getElementById('pctype').value;

            if (name === '' || latitude === '' || longitude === '' || id === '' || paddy === '' || district === '' || revenue_district === '') {"""

content = content.replace(js_val, new_js_val)

with open("pds_district_p/PCAdd.php", "w", encoding="utf-8") as f:
    f.write(content)

# Apply changes to pds_district_p/PCEdit.php
print("Updating pds_district_p/PCEdit.php...")
with open("pds_district_p/PCEdit.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '$paddy = "";\n$active = "";',
    '$paddy = "";\n$active = "";\n$revenue_district = "";'
)
content = content.replace(
    "$longitude = $row['PC_Long'];\n\t\t$paddy = $row['PC_Paddy'];\n\t\t$active = $row['active'];",
    "$longitude = $row['PC_Long'];\n\t\t$paddy = $row['PC_Paddy'];\n\t\t$active = $row['active'];\n\t\t$revenue_district = $row['Revenue_District'];"
)

edit_longitude_group = """\t\t\t\t\t\t\t\t\t\t\t<div class="form-group">
                                                <label class="col-md-3 control-label">Longitude of PC*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="longitude" name="longitude" value="<?php echo $longitude ?>" required />
                                                    </div>
                                                    <span class="help-block">Longitude of PC</span>
                                                </div>
                                            </div>"""

new_edit_longitude_group = edit_longitude_group + """\n\t\t\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t<div class="form-group">
                                                <label class="col-md-3 control-label">Revenue District*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                         <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                         <input type="text" class="form-control" id="revenue_district" name="revenue_district" value="<?php echo $revenue_district ?>" required />
                                                     </div>
                                                     <span class="help-block">Revenue District</span>
                                                 </div>
                                             </div>"""

content = content.replace(edit_longitude_group, new_edit_longitude_group)

js_val_edit = """\t\t\tvar paddy = document.getElementById('paddy').value;
            var district = document.getElementById('district').value;
            //var pctype = document.getElementById('pctype').value;

            if (name === '' || latitude === '' || longitude === '' || id === '' || paddy === '' || district === '') {"""

new_js_val_edit = """\t\t\tvar paddy = document.getElementById('paddy').value;
            var district = document.getElementById('district').value;
            var revenue_district = document.getElementById('revenue_district').value;
            //var pctype = document.getElementById('pctype').value;

            if (name === '' || latitude === '' || longitude === '' || id === '' || paddy === '' || district === '' || revenue_district === '') {"""

content = content.replace(js_val_edit, new_js_val_edit)

with open("pds_district_p/PCEdit.php", "w", encoding="utf-8") as f:
    f.write(content)

# Apply changes to pds_district_p/api/PCAdd.php
print("Updating pds_district_p/api/PCAdd.php...")
with open("pds_district_p/api/PCAdd.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '    $id = $_POST["id"];\n    $paddy = $_POST["paddy"];',
    '    $id = $_POST["id"];\n    $paddy = $_POST["paddy"];\n    $revenue_district = formatName($_POST["revenue_district"]);'
)
content = content.replace(
    '    $PC->setName($name);\n    $PC->setId($id);\n    $PC->setPaddy($paddy);\n    $PC->setActive("1");',
    '    $PC->setName($name);\n    $PC->setId($id);\n    $PC->setPaddy($paddy);\n    $PC->setActive("1");\n    $PC->setRevenueDistrict($revenue_district);'
)

with open("pds_district_p/api/PCAdd.php", "w", encoding="utf-8") as f:
    f.write(content)

# Apply changes to pds_district_p/api/PCEdit.php
print("Updating pds_district_p/api/PCEdit.php...")
with open("pds_district_p/api/PCEdit.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '    $paddy = $_POST["paddy"];\n    $uniqueid = $_POST["uniqueid"];\n    $active = $_POST["active"];',
    '    $paddy = $_POST["paddy"];\n    $uniqueid = $_POST["uniqueid"];\n    $active = $_POST["active"];\n    $revenue_district = formatName($_POST["revenue_district"]);'
)
content = content.replace(
    '    $PC->setName($name);\n    $PC->setId($id);\n    $PC->setPaddy($paddy);\n    $PC->setActive($active);',
    '    $PC->setName($name);\n    $PC->setId($id);\n    $PC->setPaddy($paddy);\n    $PC->setActive($active);\n    $PC->setRevenueDistrict($revenue_district);'
)

with open("pds_district_p/api/PCEdit.php", "w", encoding="utf-8") as f:
    f.write(content)

print("District files updated successfully!")
