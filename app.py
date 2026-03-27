from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import uvicorn
from fastapi.middleware.cors import CORSMiddleware
import time
from typing import Optional 

app = FastAPI(title="FastShiz API")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  
    allow_credentials=True,
    allow_methods=["*"],  
    allow_headers=["*"], 
    expose_headers=["*"]
)

from model import FastShiz
chat_model = FastShiz()

class ChatRequest(BaseModel):
    message: str

class ChatResponse(BaseModel):
    response: str
    time_ms: Optional[float] = None

@app.get("/")
async def root():
    return {"status": "ok", "model": "FastShiz"}

@app.post("/chat", response_model=ChatResponse)
async def chat(request: ChatRequest):
    try:
        start_time = time.time()        
        response = chat_model.quick_answer(request.message)        
        process_time = (time.time() - start_time) * 1000
        
        return ChatResponse(
            response=response,
            time_ms=round(process_time, 2)
        )
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.get("/health")
async def health():
    return {"status": "healthy"}

if __name__ == "__main__":
    uvicorn.run(app, host="0.0.0.0", port=8080)