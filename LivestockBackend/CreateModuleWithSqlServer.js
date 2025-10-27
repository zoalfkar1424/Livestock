const fs = require('fs')
const path = require('path')
const fsExtra = require('fs-extra')
var mysql = require('mysql');
const sql = require('mssql');

const args = process.argv.slice(2)
const params = {}
for (let i = 0; i < args.length; i++) {
    const arg = args[i]
    if (arg.startsWith('--')) {
        const [key, value] = arg.slice(2).split('=')
        params[key] = value
    }
}

const oldNameSpace = `\\TemplateModule\\`
const nameSpace = `\\${params.nameSpace ?? params.newModuleName}\\`
const oldName = "TemplateModule"
const newName = params.newModuleName
const tableName = params.table
const newFolderPath = `app/Modules/${nameSpace}`
let columns = ['key']

const getColumnsOfTable = async (tableName) => {
    // Configuration object for SQL Server
    const config = {
        user: 'sa',         // SQL Server username
        password: 'sa',     // SQL Server password
        server: 'IBAAIBRAHIM',  // SQL Server address (e.g., localhost, 192.168.1.1)
        database: 'Lms', // Database name
        options: {
            encrypt: true,            // Use encryption if required
            trustServerCertificate: true // Required for self-signed certificates
        }
    };
    try {
        // Connect to the database
        let pool = await sql.connect(config);

        // Query to get columns of the specified table
        let query = `
            SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_NAME = @tableName
        `;

        // Execute the query
        let result = await pool.request()
            .input('tableName', sql.VarChar, tableName)
            .query(query);

        // Close the database connection
        sql.close();
        return result.recordset;
    } catch (err) {
        console.error('SQL error', err);
    }
}

const types = (type) => {
    type = type.toLowerCase();
    if (type.indexOf('bit') > -1 || type.indexOf('bool') > -1) {
        return 'bool'
    }
    if (type.indexOf('int') > -1 || type.indexOf('tinyint') > -1 || type.indexOf('real') > -1) {
        return 'integer'
    }
    if (type.indexOf('varchar') > -1 || type.indexOf('datetime') > -1 || type.indexOf('nvarchar') > -1 || type.indexOf('time') > -1 || type.indexOf('date') > -1 || type.indexOf('enum') > -1) {
        return 'string'
    }
    if (type.indexOf('double') > -1 || type.indexOf('float') > -1 || type.indexOf('decimal') > -1) {
        return 'float'
    }
}

const oldDtoAttrs = "public $key;"

const newDtoAttrs = (key, type) => {
    return `/** @var ${types(type)} $${key} */
    public $${key};\n\n\n`
}

const oldRequestRules = "            'key' => ['required']"

const newRequestRules = (key, type) => {
    return `            '${key}' => ['required', '${types(type)}'],\n`
}

async function replaceInFile(filePath, oldText, newText, columns) {
    let data = fs.readFileSync(filePath, 'utf8')
    data = data.replaceAll(oldNameSpace, nameSpace)
    data = data.replace(new RegExp(oldText, 'g'), newText)

    if (filePath.endsWith("StoreTemplateModuleDTO.php")) {
        let StoreDtoAttrs = ""
        let StoreDtoData = ""
        columns.forEach(column => {
            StoreDtoAttrs += newDtoAttrs(column.Field, column.Type)
            StoreDtoData += `            "${column.Field}" => $request["${column.Field}"],\n`
        })
        data = data.replace(oldDtoAttrs, StoreDtoAttrs)
        data = data.replace(`            'key' => $request['key']`, StoreDtoData)
    }

    if (filePath.endsWith("UpdateTemplateModuleDTO.php")) {
        let UpdateDtoAttrs = ""
        let UpdateDtoData = ""
        columns.forEach(column => {
            UpdateDtoAttrs += newDtoAttrs(column.Field, column.Type)
            UpdateDtoData += `            "${column.Field}" => isset($request["${column.Field}"]) ? $request["${column.Field}"] : $${newName}->${column.Field},\n`
        })
        data = data.replace(oldDtoAttrs, UpdateDtoAttrs)
        data = data.replace(`            'key' => isset($request['key'])`, UpdateDtoData)
    }

    if (filePath.endsWith("StoreTemplateModuleRequest.php")) {
        let StoreResuestRules = ""
        columns.forEach(column => {
            StoreResuestRules += newRequestRules(column.Field, column.Type)
        })
        data = data.replace(oldRequestRules, StoreResuestRules)
    }

    if (filePath.endsWith("TemplateModule.php")) {
        let ModelData = ""
        columns.forEach(column => {
            ModelData += `        "${column.Field}",\n`
        })
        data = data.replace(`        'key',`, ModelData)
    }

    fs.writeFileSync(filePath, data, 'utf8')
}

const copyFolder = () => {
    const sourceDir = path.join(__dirname, "app/Modules/TemplateModule")
    const destinationDir = path.join(__dirname, `app/Modules/${nameSpace}`)
    try {
        fsExtra.copySync(sourceDir, destinationDir)
        // console.log(`Copied directory from ${sourceDir} to ${destinationDir}`)
    } catch (err) {
        console.error(err)
    }
}

async function renameFilesAndFolders(dir) {
    const files = fs.readdirSync(dir)
    for (const file of files) {
        const filePath = path.join(dir, file)
        const newFilePath = path.join(dir, file.replace(oldName, newName))
        // console.log(filePath, '-----', newFilePath)

        if (fs.lstatSync(filePath).isDirectory()) {
            await renameFilesAndFolders(filePath, oldName, newName)
            fs.renameSync(filePath, newFilePath)
        } else {
            await replaceInFile(filePath, oldName, newName, columns)
            fs.renameSync(filePath, newFilePath)
        }
    }
}

// Usage
async function boot() {
    if (tableName) {
        columns = await getColumnsOfTable(tableName);
        columns = columns.filter(x => x.COLUMN_NAME !== 'Id' && x.COLUMN_NAME !== 'CreateDate' && x.COLUMN_NAME !== 'UpdateDate')
        columns = columns.map(x => ({Field: x.COLUMN_NAME, Type: x.DATA_TYPE}))
        // console.log(columns)
    }
    copyFolder()
    await renameFilesAndFolders(path.join(__dirname, newFolderPath))
    process.exit()
}

boot()

