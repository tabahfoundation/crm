const API_TOKEN_PLACEHOLDER = 'REPLACE_WITH_TOKEN';
const SHEETS = { MATERIALS:'MaterialsState', NOTES:'Notes', ACTIVITY:'ActivityLog', APPROVALS:'Approvals', SETTINGS:'Settings' };

function doPost(e){
  const token = (e?.parameter?.token) || (e?.headers && (e.headers['X-API-TOKEN']||e.headers['x-api-token'])) || '';
  if (token !== getApiToken_()) return json_({ok:false,error:'unauthorized'});
  const body = JSON.parse(e.postData.contents || '{}');
  return json_(route_(body.action, body.payload || {}));
}
function doGet(e){
  const action=e.parameter.action||'getState';
  return json_(route_(action, e.parameter||{}));
}
function route_(action,payload){
  switch(action){
    case 'getDashboardData': return getState_();
    case 'getState': return getState_();
    case 'updateMaterialField': return updateMaterialField_(payload);
    case 'addNote': return addNote_(payload);
    case 'resolveNote': return resolveNote_(payload);
    case 'updateApproval': return updateApproval_(payload);
    case 'appendActivityLog': return appendActivityLog_(payload);
    case 'importState': return importState_(payload);
    case 'exportState': return getState_();
    default: return {ok:false,error:'unknown_action'};
  }
}
function getApiToken_(){ return PropertiesService.getScriptProperties().getProperty('API_TOKEN') || API_TOKEN_PLACEHOLDER; }
function ss_(){ return SpreadsheetApp.getActiveSpreadsheet(); }
function sh_(name,headers){ const s=ss_().getSheetByName(name) || ss_().insertSheet(name); if(s.getLastRow()===0) s.appendRow(headers); return s; }
function rows_(sheet){ const v=sheet.getDataRange().getValues(); if(v.length<2) return []; const h=v[0]; return v.slice(1).map(r=>Object.fromEntries(h.map((k,i)=>[k,r[i]]))); }
function append_(sheet,obj){ const headers=sheet.getRange(1,1,1,sheet.getLastColumn()).getValues()[0]; sheet.appendRow(headers.map(h=>obj[h]||'')); }
function getState_(){
  return {ok:true,materials:rows_(sh_(SHEETS.MATERIALS,['materialId','field','value','updatedAt'])),notes:rows_(sh_(SHEETS.NOTES,['noteId','materialId','noteType','noteText','status','createdBy','createdAt','resolvedBy','resolvedAt'])),activity:rows_(sh_(SHEETS.ACTIVITY,['logId','materialId','actionType','field','oldValue','newValue','user','timestamp'])),approvals:rows_(sh_(SHEETS.APPROVALS,['materialId','approvalStatus','approvalLevel','approvedBy','approvedAt','approvalNote']))};
}
function updateMaterialField_(p){ append_(sh_(SHEETS.MATERIALS,['materialId','field','value','updatedAt']),{materialId:p.materialId,field:p.field,value:p.value,updatedAt:new Date().toISOString()}); return {ok:true}; }
function addNote_(p){ append_(sh_(SHEETS.NOTES,['noteId','materialId','noteType','noteText','status','createdBy','createdAt','resolvedBy','resolvedAt']),p); return {ok:true}; }
function resolveNote_(p){ append_(sh_(SHEETS.NOTES,['noteId','materialId','noteType','noteText','status','createdBy','createdAt','resolvedBy','resolvedAt']),p); return {ok:true}; }
function updateApproval_(p){
  if(p.approvalLevel==='final' && p.approvalStatus==='approved'){
    const open = rows_(sh_(SHEETS.NOTES,['noteId','materialId','noteType','noteText','status','createdBy','createdAt','resolvedBy','resolvedAt']))
      .some(n=>n.materialId===p.materialId && n.status==='open' && ['editorial','fiqhi','design','motion','publishing','production'].indexOf(n.noteType)>=0);
    if(open) return {ok:false,error:'blocked_open_notes'};
  }
  append_(sh_(SHEETS.APPROVALS,['materialId','approvalStatus','approvalLevel','approvedBy','approvedAt','approvalNote']),p); return {ok:true};
}
function appendActivityLog_(p){ append_(sh_(SHEETS.ACTIVITY,['logId','materialId','actionType','field','oldValue','newValue','user','timestamp']),p); return {ok:true}; }
function importState_(p){
  (p.notes||[]).forEach(n=>addNote_(n)); (p.activity||[]).forEach(a=>appendActivityLog_(a)); (p.approvals||[]).forEach(a=>updateApproval_(a));
  return {ok:true};
}
function json_(obj){ return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON); }
