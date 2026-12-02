from pathlib import Path
import pandas as pd

DATASET_DIR = Path(__file__).resolve().parent.parent / "dataset"

FICHEIROS = {
    "temp": "temperatura_humidade",
    "passagens": "passagens",
    "bandwidth": "bandwidth",
}


def carregar_csv(nome):
    caminho = DATASET_DIR / f"{nome}.csv"
    df = pd.read_csv(caminho, parse_dates=["created_at"])
    df.columns = df.columns.str.lower()
    df = df[df["created_at"] >= "2026-08-26"]
    df = df.sort_values("created_at")
    return df


def carregar_todos():
    dados = {}
    for chave, ficheiro in FICHEIROS.items():
        dados[chave] = carregar_csv(ficheiro)
    return dados


if __name__ == "__main__":
    dados = carregar_todos()
    for nome, df in dados.items():
        print(nome, df.shape, df["created_at"].min(), df["created_at"].max())
