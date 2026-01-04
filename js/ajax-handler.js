// Gestionnaire AJAX pour les requêtes PHP
class AjaxHandler {
    static async request(url, options = {}) {
        const defaults = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            },
            body: null
        };
        
        const config = { ...defaults, ...options };
        
        // Convertir le body en JSON si c'est un objet
        if (config.body && typeof config.body === 'object') {
            config.body = JSON.stringify(config.body);
        }
        
        try {
            const response = await fetch(url, config);
            
            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status}`);
            }
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Erreur AJAX:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    // Méthode GET
    static async get(url, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const fullUrl = queryString ? `${url}?${queryString}` : url;
        
        return await this.request(fullUrl, { method: 'GET' });
    }
    
    // Méthode POST
    static async post(url, data = {}) {
        return await this.request(url, {
            method: 'POST',
            body: data
        });
    }
    
    // Méthode PUT
    static async put(url, data = {}) {
        return await this.request(url, {
            method: 'PUT',
            body: data
        });
    }
    
    // Méthode DELETE
    static async delete(url, data = {}) {
        return await this.request(url, {
            method: 'DELETE',
            body: data
        });
    }
    
    // Upload de fichiers
    static async uploadFile(url, formData) {
        return await this.request(url, {
            method: 'POST',
            headers: {},
            body: formData
        });
    }
}

// Utilisation globale
window.AjaxHandler = AjaxHandler;