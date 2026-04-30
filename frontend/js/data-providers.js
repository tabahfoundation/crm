window.TabahProviders = {
  contacts: {
    async list(localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{ const r=await window.TabahApiClient.get('/contacts'); return r.data || r; } catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(); throw e; } } return localFallback?localFallback():[]; },
    async create(payload, localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{return await window.TabahApiClient.post('/contacts', payload);}catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(payload); throw e;} } return localFallback?localFallback(payload):null;},
    async update(id,payload,localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{return await window.TabahApiClient.put(`/contacts/${id}`, payload);}catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(id,payload); throw e;} } return localFallback?localFallback(id,payload):null;},
    async delete(id,localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{return await window.TabahApiClient.delete(`/contacts/${id}`);}catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(id); throw e;} } return localFallback?localFallback(id):null;}
  },
  segments: {
    async list(localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{ const r=await window.TabahApiClient.get('/segments'); return r.data || r; } catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(); throw e; } } return localFallback?localFallback():[]; },
    async create(payload,localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{return await window.TabahApiClient.post('/segments',payload);}catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(payload); throw e;} } return localFallback?localFallback(payload):null;},
    async update(id,payload,localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{return await window.TabahApiClient.put(`/segments/${id}`,payload);}catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(id,payload); throw e;} } return localFallback?localFallback(id,payload):null;},
    async delete(id,localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{return await window.TabahApiClient.delete(`/segments/${id}`);}catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(id); throw e;} } return localFallback?localFallback(id):null;}
  },
  notifications: {
    async list(localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{ return await window.TabahApiClient.get('/notifications'); } catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(); throw e; } } return localFallback?localFallback():[]; },
    unreadCount(){ return window.TabahApiClient.get('/notifications/unread-count'); },
    markRead(id){ return window.TabahApiClient.post(`/notifications/${id}/mark-read`,{}); },
    markAllRead(){ return window.TabahApiClient.post('/notifications/mark-all-read',{}); },
    remove(id){ return window.TabahApiClient.delete(`/notifications/${id}`); }
  },
  search: { async run(q,types,localFallback){ if(window.TabahCRMConfig.USE_BACKEND_API){ try{ return await window.TabahApiClient.get(`/search?q=${encodeURIComponent(q)}&types=${encodeURIComponent(types.join(','))}`); } catch(e){ if(window.TabahCRMConfig.FALLBACK_TO_LOCAL_STORAGE&&localFallback) return localFallback(); throw e; } } return localFallback?localFallback():[]; } }
};
