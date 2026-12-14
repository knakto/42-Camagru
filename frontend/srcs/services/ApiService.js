class ApiError extends Error {
    constructor(message, status, errors = null) {
        super(message);
        this.name = "ApiError";
        this.status = status;
        this.errors = errors;
    }
}

export default class Api {
  constructor(){
    this.url = "http://localhost:8443/api/v1"; 
  }
  async get(enpoint, payload={}){
    let response;
    let data;

    try{
      response = await fetch(this.url.concat(enpoint), {
        method: 'GET',
        ...payload
      });
    }catch{
      throw new ApiError("Unable to connect to server", response.status);
    }

    try {
      data = await response.json();
    } catch {
      throw new ApiError("Invalid server response", response.status);
    }


    if (!response.ok) {
      throw new ApiError(
        data.message || "request failed.",
        response.status,
        data.error
      );
    }

    return data;
  }

  async post(enpoint, payload = {}){
    let response;
    let data;

    try{
      response = await fetch(this.url.concat(enpoint), {
        method: 'POST',
        ...payload
      });
    }catch{
      throw new ApiError("Unable to connect to server", response.status);
    }

    try {
      data = await response.json();
    } catch {
      throw new ApiError("Invalid server response", response.status);
    }

    if (!response.ok) {
      throw new ApiError(
        data.message || "request failed.",
        response.status,
        data.error
      );
    }

    return data;
  }

  async register(formData)
  {
    try{
      const data = Object.fromEntries(formData.entries());
      return await this.post(`/auth`, {
        header: {
          "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body:JSON.stringify(data)
      });
    }catch(e) { throw e; }
  }

  async login(formData)
  {
    try{
      const data = Object.fromEntries(formData.entries());
      console.log(data);
      return await this.post(`/auth/login`, {
        header: { "Content-Type": "application/json" },
        body:JSON.stringify(data)
      });
    }catch(e) { 
      return {status: e.status, success:false}
    }
  }

  async resendVerification()
  {
    try{
      await this.post(`/reset-token`);
    }catch(e) { throw e; }
  }

  async verifyEmail(data)
  {
    try{
      const params = new URLSearchParams({ verify_token: data });
      await this.get(`/verify-token?${params}`);
    }catch(e) { throw e; }
  }

  async resetRequest(formData)
  {
    try{
      const data = Object.fromEntries(formData.entries());
      return await this.post(`/reset-request`, {
        header: {
          "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body:JSON.stringify(data)
      });
    }catch(e) { throw e; }
  }

  async resetTokenCheck(formData)
  {
    try{
      const data = Object.fromEntries(formData.entries());
      return await this.post(`/reset-expire`, {
        header: {
          "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body:JSON.stringify(data)
      });
    }catch(e) { throw e; }
  }

  async resetPassword(formData)
  {
    try{
      const data = Object.fromEntries(formData.entries());
      return await this.post(`/reset`, {
        header: {
          "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body:JSON.stringify(data)
      });
    }catch(e) { throw e; }
  }
}
