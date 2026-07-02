import os

# 1. pds_district_p/api/BulkPCDownload.php
print("Updating pds_district_p/api/BulkPCDownload.php...")
with open("pds_district_p/api/BulkPCDownload.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '    "Paddy_Procurement"    => "PC_Paddy",\n    "Active/Not-Active"    => "active"',
    '    "Paddy_Procurement"    => "PC_Paddy",\n    "Active/Not-Active"    => "active",\n    "Revenue_District" => "Revenue_District"'
)

with open("pds_district_p/api/BulkPCDownload.php", "w", encoding="utf-8") as f:
    f.write(content)


# 2. pds_district_p/api/BulkPCDownloadEdit.php
print("Updating pds_district_p/api/BulkPCDownloadEdit.php...")
with open("pds_district_p/api/BulkPCDownloadEdit.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '    "Paddy_Procurement" => "PC_Paddy",\n\t"Active/Not-Active" => "active"',
    '    "Paddy_Procurement" => "PC_Paddy",\n\t"Active/Not-Active" => "active",\n\t"Revenue_District" => "Revenue_District"'
)

with open("pds_district_p/api/BulkPCDownloadEdit.php", "w", encoding="utf-8") as f:
    f.write(content)


# 3. pds_district_p/api/BulkPCData.php
print("Updating pds_district_p/api/BulkPCData.php...")
with open("pds_district_p/api/BulkPCData.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '    "Paddy_Procurement"     => "PC_Paddy",\n    "Active/Not-Active"     => "active"',
    '    "Paddy_Procurement"     => "PC_Paddy",\n    "Active/Not-Active"     => "active",\n    "Revenue_District"      => "Revenue_District"'
)

content = content.replace(
    '    $district = $name = $id = $latitude = $longitude = $paddy = $active = -1;',
    '    $district = $name = $id = $latitude = $longitude = $paddy = $active = $revenue_district = -1;'
)

content = content.replace(
    '                    case "Paddy_Procurement": $paddy = $j; break;\n                    case "Active/Not-Active": $active = $j; break;',
    '                    case "Paddy_Procurement": $paddy = $j; break;\n                    case "Active/Not-Active": $active = $j; break;\n                    case "Revenue_District": $revenue_district = $j; break;'
)

content = content.replace(
    '                $district < 0 || $name < 0 || $id < 0 ||\n                $latitude < 0 || $longitude < 0 ||\n                $paddy < 0 || $active < 0',
    '                $district < 0 || $name < 0 || $id < 0 ||\n                $latitude < 0 || $longitude < 0 ||\n                $paddy < 0 || $active < 0 || $revenue_district < 0'
)

content = content.replace(
    '        $PC->setPaddy($column[$paddy]);\n        $PC->setActive($column[$active]);',
    '        $PC->setPaddy($column[$paddy]);\n        $PC->setActive($column[$active]);\n        $PC->setRevenueDistrict($column[$revenue_district]);'
)

with open("pds_district_p/api/BulkPCData.php", "w", encoding="utf-8") as f:
    f.write(content)


# 4. pds_district_p/api/BulkPCDataEdit.php
print("Updating pds_district_p/api/BulkPCDataEdit.php...")
with open("pds_district_p/api/BulkPCDataEdit.php", "r", encoding="utf-8") as f:
    content = f.read()

content = content.replace(
    '    "Paddy_Procurement" => "PC_Paddy",\n    "Active/Not-Active" => "active"',
    '    "Paddy_Procurement" => "PC_Paddy",\n    "Active/Not-Active" => "active",\n    "Revenue_District" => "Revenue_District"'
)

# Replace $active = -1; in both spots
content = content.replace(
    '            $paddy = -1;\n            $active = -1;',
    '            $paddy = -1;\n            $active = -1;\n            $revenue_district = -1;'
)

content = content.replace(
    'if($district<0 or $name<0 or $id<0 or $paddy<0 or $latitude<0 or $longitude<0 or $active<0)',
    'if($district<0 or $name<0 or $id<0 or $paddy<0 or $latitude<0 or $longitude<0 or $active<0 or $revenue_district<0)'
)

content = content.replace(
    '                    filterData($column[$paddy]);\n                    filterData($column[$active]);',
    '                    filterData($column[$paddy]);\n                    filterData($column[$active]);\n                    filterData($column[$revenue_district]);'
)

content = content.replace(
    '                    $PC->setPaddy($column[$paddy]);\n                    $PC->setActive($column[$active]);',
    '                    $PC->setPaddy($column[$paddy]);\n                    $PC->setActive($column[$active]);\n                    $PC->setRevenueDistrict($column[$revenue_district]);'
)

content = content.replace(
    '                            case "Paddy_Procurement":\n                                $paddy = $j;\n                                break;\n                            case "Active/Not-Active":\n                                $active = $j;\n                                break;',
    '                            case "Paddy_Procurement":\n                                $paddy = $j;\n                                break;\n                            case "Active/Not-Active":\n                                $active = $j;\n                                break;\n                            case "Revenue_District":\n                                $revenue_district = $j;\n                                break;'
)

with open("pds_district_p/api/BulkPCDataEdit.php", "w", encoding="utf-8") as f:
    f.write(content)

print("District bulk files updated successfully!")
