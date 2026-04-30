window.TabahCRMConfig = window.TabahCRMConfig || {
  API_BASE_URL: '/api',
  USE_BACKEND_API: true,
  FALLBACK_TO_LOCAL_STORAGE: true,
};

window.TabahApiClient = {
  token: null,
  setToken(token){ this.token = token; },
  async request(method, path, body){
    const headers = {'Content-Type':'application/json'};
    if(this.token) headers.Authorization = `Bearer ${this.token}`;
    const res = await fetch(`${window.TabahCRMConfig.API_BASE_URL}${path}`, {method, headers, body: body ? JSON.stringify(body):undefined, credentials:'include'});
    let data={}; try{ data = await res.json(); }catch(e){}
    if(res.status===401) throw {type:'unauthorized', data};
    if(res.status===403) throw {type:'forbidden', data};
    if(res.status===422) throw {type:'validation', data};
    if(!res.ok) throw {type:'error', data};
    return data;
  },
  get(path){ return this.request('GET', path); }, post(path,b){ return this.request('POST', path,b); }, put(path,b){ return this.request('PUT', path,b); }, delete(path){ return this.request('DELETE', path); },
  login(email,password){ return this.post('/login',{email,password}); }, logout(){ return this.post('/logout',{}); }, me(){ return this.get('/me'); },
};
