# Practical 5: K-Means & Hierarchical Clustering on sales_data_sample.csv
# Determines the optimal number of clusters using the Elbow Method (WCSS) & Silhouette Score.
import os
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
from sklearn.preprocessing import StandardScaler
from sklearn.cluster import KMeans, AgglomerativeClustering
from sklearn.metrics import silhouette_score
from sklearn.decomposition import PCA

# --- TASK 1: Load and preprocess numeric features (or generate fallback data) ---
if os.path.exists("sales_data_sample.csv"):
    df = pd.read_csv("sales_data_sample.csv", encoding="latin1")
    numeric = df.select_dtypes(include=np.number).dropna(axis=1, how="all").fillna(0)
else:
    rng = np.random.default_rng(12)
    numeric = pd.DataFrame(
        np.vstack([
            rng.normal([20, 30], [4, 5], (80, 2)),
            rng.normal([60, 70], [5, 4], (80, 2)),
            rng.normal([90, 20], [4, 5], (80, 2))
        ]),
        columns=["Annual_Spend", "Orders"]
    )

if numeric.shape[1] < 2:
    raise ValueError("Dataset must contain at least two numeric columns.")

X = StandardScaler().fit_transform(numeric)

# --- TASK 2: Determine optimal clusters using Elbow Method (WCSS) & Silhouette Score ---
wcss = []
scores = []
k_range = range(2, 8)

for k in k_range:
    kmeans = KMeans(n_clusters=k, random_state=42, n_init=10)
    labels = kmeans.fit_predict(X)
    wcss.append(kmeans.inertia_)
    scores.append((k, silhouette_score(X, labels)))

print("WCSS (Elbow values):", list(zip(k_range, [round(w, 2) for w in wcss])))
best_k = max(scores, key=lambda z: z[1])[0]
print("Silhouette scores:", scores)
print("Selected number of clusters:", best_k)

# --- TASK 3: Implement K-Means and Agglomerative Hierarchical Clustering ---
km = KMeans(n_clusters=best_k, random_state=42, n_init=10).fit_predict(X)
hc = AgglomerativeClustering(n_clusters=best_k).fit_predict(X)

# --- TASK 4: Plot Elbow Curve, K-Means Clusters, and Hierarchical Clusters ---
coords = PCA(n_components=2).fit_transform(X)
fig, axes = plt.subplots(1, 3, figsize=(15, 4))

axes[0].plot(list(k_range), wcss, marker="o")
axes[0].set_title("Elbow Method (WCSS)")
axes[0].set_xlabel("Number of clusters (k)")
axes[0].set_ylabel("WCSS / Inertia")

axes[1].scatter(coords[:, 0], coords[:, 1], c=km)
axes[1].set_title("K-Means Clustering")

axes[2].scatter(coords[:, 0], coords[:, 1], c=hc)
axes[2].set_title("Hierarchical Clustering")

plt.tight_layout()
plt.savefig("clustering_result.png", dpi=150)
plt.show()

