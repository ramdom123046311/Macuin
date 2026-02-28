from fastapi import FastAPI

app = FastAPI(title="MACUIN API")

@app.get("/")
def root():
    return {"message": "API de MACUIN"}