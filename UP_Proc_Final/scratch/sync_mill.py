import os
import shutil

# 1. Copy structures/Mill.php directly from admin to district
print("Copying Mill structure class...")
shutil.copyfile("pds_admin_p/structures/Mill.php", "pds_district_p/structures/Mill.php")


# 2. Update Mill.php files (admin and district)
print("Updating Mill.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/Mill.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
        
        # Add table header
        content = content.replace(
            '<th style="font-size:15px">Milling Process</th>',
            '<th style="font-size:15px">Milling Process</th>\n\t\t\t\t\t\t\t\t\t\t\t\t<th style="font-size:15px">Revenue District</th>'
        )
        
        # Add table row cell
        content = content.replace(
            '"<td>{$row[\'milling_capacity\']}</td>".',
            '"<td>{$row[\'milling_capacity\']}</td>".\n                                            "<td>{$row[\'Revenue_District\']}</td>".'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 3. Update MillAdd.php files (admin and district)
print("Updating MillAdd.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/MillAdd.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
        
        # Add form group for Revenue District after Longitude
        longitude_group = """\t\t\t\t\t\t\t\t\t\t\t<div class="form-group">
                                                <label class="col-md-3 control-label">Longitude*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="longitude" name="longitude" required />
                                                    </div>
                                                    <span class="help-block">Longitude</span>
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
        
        # Let's handle different indentation / newline characters just in case
        if longitude_group in content:
            content = content.replace(longitude_group, new_longitude_group)
        else:
            # Fallback if whitespaces differ slightly
            content = content.replace(
                'id="longitude" name="longitude" required />',
                'id="longitude" name="longitude" required />\n                                                    </div>\n                                                    <span class="help-block">Longitude</span>\n                                                </div>\n                                            </div>\n                                            <div class="form-group">\n                                                <label class="col-md-3 control-label">Revenue District*</label>\n                                                <div class="col-md-9">\n                                                    <div class="input-group">\n                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>\n                                                        <input type="text" class="form-control" id="revenue_district" name="revenue_district" required />\n                                                    </div>\n                                                    <span class="help-block">Revenue District</span>\n                                                </div>\n                                            </div>'
            )
            # Remove redundant trailing block if fallback was hit
            # This is safe because we replaced the longitude field plus container
            pass
        
        # Update JS validation block
        js_val = "if (name === '' || latitude === '' || longitude === '' || id === '' || district === '' || milling_capacity === '') {"
        new_js_val = "var revenue_district = document.getElementById('revenue_district').value;\n            if (name === '' || latitude === '' || longitude === '' || id === '' || district === '' || milling_capacity === '' || revenue_district === '') {"
        content = content.replace(js_val, new_js_val)
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 4. Update MillEdit.php files (admin and district)
print("Updating MillEdit.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/MillEdit.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '$active = "";',
            '$active = "";\n$revenue_district = "";'
        )
        content = content.replace(
            "$active = $row['active'];",
            "$active = $row['active'];\n\t\t$revenue_district = $row['Revenue_District'];"
        )
        
        edit_longitude_group = """\t\t\t\t\t\t\t\t\t\t\t<div class="form-group">
                                                <label class="col-md-3 control-label">Longitude*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="longitude" name="longitude" value="<?php echo $longitude ?>" required />
                                                    </div>
                                                    <span class="help-block">Longitude</span>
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
                                             
        if edit_longitude_group in content:
            content = content.replace(edit_longitude_group, new_edit_longitude_group)
        else:
            content = content.replace(
                'id="longitude" name="longitude" value="<?php echo $longitude ?>" required />',
                'id="longitude" name="longitude" value="<?php echo $longitude ?>" required />\n                                                    </div>\n                                                    <span class="help-block">Longitude</span>\n                                                </div>\n                                            </div>\n                                            <div class="form-group">\n                                                <label class="col-md-3 control-label">Revenue District*</label>\n                                                <div class="col-md-9">\n                                                    <div class="input-group">\n                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>\n                                                        <input type="text" class="form-control" id="revenue_district" name="revenue_district" value="<?php echo $revenue_district ?>" required />\n                                                    </div>\n                                                    <span class="help-block">Revenue District</span>\n                                                </div>\n                                            </div>'
            )
            
        js_val = "if (name === '' || latitude === '' || longitude === '' || id === '' || district === '' || milling_capacity === '') {"
        new_js_val = "var revenue_district = document.getElementById('revenue_district').value;\n            if (name === '' || latitude === '' || longitude === '' || id === '' || district === '' || milling_capacity === '' || revenue_district === '') {"
        content = content.replace(js_val, new_js_val)
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 5. Update api/MillAdd.php files (admin and district)
print("Updating api/MillAdd.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/api/MillAdd.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '    $milling_capacity = $_POST["milling_capacity"];',
            '    $milling_capacity = $_POST["milling_capacity"];\n    $revenue_district = formatName($_POST["revenue_district"]);'
        )
        content = content.replace(
            '    $Mill->setMillingCapacity($milling_capacity);',
            '    $Mill->setMillingCapacity($milling_capacity);\n    $Mill->setRevenueDistrict($revenue_district);'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 6. Update api/MillEdit.php files (admin and district)
print("Updating api/MillEdit.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/api/MillEdit.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '    $milling_capacity = $_POST["milling_capacity"];',
            '    $milling_capacity = $_POST["milling_capacity"];\n    $revenue_district = formatName($_POST["revenue_district"]);'
        )
        content = content.replace(
            '    $Mill->setMillingCapacity($milling_capacity);',
            '    $Mill->setMillingCapacity($milling_capacity);\n    $Mill->setRevenueDistrict($revenue_district);'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 7. Update api/BulkMillDownload.php files (admin and district)
print("Updating api/BulkMillDownload.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/api/BulkMillDownload.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '    "Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active"',
            '    "Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active",\n\t"Revenue_District" => "Revenue_District"'
        )
        # also check alternative spacing
        content = content.replace(
            '    "Milling Process" => "milling_capacity",\n    "Active/Not-Active" => "active"',
            '    "Milling Process" => "milling_capacity",\n    "Active/Not-Active" => "active",\n    "Revenue_District" => "Revenue_District"'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 8. Update api/BulkMillDownloadEdit.php files (admin and district)
print("Updating api/BulkMillDownloadEdit.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/api/BulkMillDownloadEdit.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '\t"Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active"',
            '\t"Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active",\n\t"Revenue_District" => "Revenue_District"'
        )
        content = content.replace(
            '    "Milling Process" => "milling_capacity",\n    "Active/Not-Active" => "active"',
            '    "Milling Process" => "milling_capacity",\n    "Active/Not-Active" => "active",\n    "Revenue_District" => "Revenue_District"'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 9. Update api/BulkMillData.php files (admin and district)
print("Updating api/BulkMillData.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/api/BulkMillData.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '\t"Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active"',
            '\t"Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active",\n\t"Revenue_District" => "revenue_district"'
        )
        content = content.replace(
            '	"Milling Process" => "milling_capacity",\n	"Active/Not-Active" => "active"',
            '	"Milling Process" => "milling_capacity",\n	"Active/Not-Active" => "active",\n	"Revenue_District" => "revenue_district"'
        )
        
        content = content.replace(
            '			$milling_capacity = -11;\n			$active = -10;',
            '			$milling_capacity = -11;\n			$active = -10;\n			$revenue_district = -1;'
        )
        
        content = content.replace(
            'if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0)',
            'if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0 or $revenue_district < 0)'
        )
        content = content.replace(
            'if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0 )',
            'if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0 or $revenue_district < 0)'
        )
        
        content = content.replace(
            '							case $reverseMapData["active"]:\n								$active = $j;\n								break;',
            '							case $reverseMapData["active"]:\n								$active = $j;\n								break;\n							case $reverseMapData["revenue_district"]:\n								$revenue_district = $j;\n								break;'
        )
        
        content = content.replace(
            '					$Mill->setMillingCapacity($column[$milling_capacity]);\n\n					$Mill->setActive($column[$active]);',
            '					$Mill->setMillingCapacity($column[$milling_capacity]);\n\n					$Mill->setActive($column[$active]);\n					$Mill->setRevenueDistrict($column[$revenue_district]);'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)


# 10. Update api/BulkMillDataEdit.php files (admin and district)
print("Updating api/BulkMillDataEdit.php files...")
for folder in ["pds_admin_p", "pds_district_p"]:
    path = f"{folder}/api/BulkMillDataEdit.php"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            
        content = content.replace(
            '\t"Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active"',
            '\t"Milling Process" => "milling_capacity",\n\t"Active/Not-Active" => "active",\n\t"Revenue_District" => "revenue_district"'
        )
        content = content.replace(
            '	"Milling Process" => "milling_capacity",\n	"Active/Not-Active" => "active"',
            '	"Milling Process" => "milling_capacity",\n	"Active/Not-Active" => "active",\n	"Revenue_District" => "revenue_district"'
        )
        
        content = content.replace(
            '			$milling_capacity = -11;\n			$active = -10;',
            '			$milling_capacity = -11;\n			$active = -10;\n			$revenue_district = -1;'
        )
        
        content = content.replace(
            'if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0)',
            'if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0 or $revenue_district < 0)'
        )
        
        content = content.replace(
            '							case $reverseMapData["active"]:\n								$active = $j;\n								break;',
            '							case $reverseMapData["active"]:\n								$active = $j;\n								break;\n							case $reverseMapData["revenue_district"]:\n								$revenue_district = $j;\n								break;'
        )
        
        content = content.replace(
            '					$Mill->setMillingCapacity($column[$milling_capacity]);\n\n					$Mill->setActive($column[$active]);',
            '					$Mill->setMillingCapacity($column[$milling_capacity]);\n\n					$Mill->setActive($column[$active]);\n					$Mill->setRevenueDistrict($column[$revenue_district]);'
        )
        
        with open(path, "w", encoding="utf-8") as f:
            f.write(content)

print("All Mill files synchronized successfully!")
