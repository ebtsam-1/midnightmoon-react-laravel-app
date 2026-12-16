import { useEffect, useState } from "react";
import { Link, useNavigate, useParams } from "react-router-dom";
import toast from "react-hot-toast";
import AxiosClient from "../../AxiosClient";

const imageUrl = import.meta.env.VITE_STORAGE_BASE_URL;
const MAX_SIZE = 5 * 1024 * 1024; // 5MB
const MAX_IMAGES = 10;
const TYPES = ["image/jpeg", "image/png", "image/webp"];

export default function ProductsForm() {
    const { id } = useParams();
    const isEdit = Boolean(id);
    const navigate = useNavigate();

    /* ---------- state ---------- */
    const [form, setForm] = useState({ title: "", description: "", price: "", category_id: "" });
    const [specs, setSpecs] = useState([{ key: "", value: "" }]);
    const [images, setImages] = useState([]); // new images: { file, url }
    const [primary, setPrimary] = useState(""); // url of the chosen primary image
    const [oldImages, setOldImages] = useState([]); // urls already on the server
    const [categories, setCategories] = useState([]);
    const [errors, setErrors] = useState({});
    const [saving, setSaving] = useState(false);

    const mainUrl = images.some((i) => i.url === primary) ? primary : images[0]?.url;

    /* ---------- load data ---------- */
    useEffect(() => {
        AxiosClient.get("/categories").then(({ data }) => setCategories(data.records));
    }, []);

    useEffect(() => {
        if (!isEdit) return;
        AxiosClient.get(`/products/${id}`)
            .then(({ data }) => {
                const p = data.record;
                setForm({
                    title: p.title ?? "",
                    description: p.description ?? "",
                    price: p.price ?? "",
                    category_id: p.category_id ?? "",
                });

                const s = typeof p.specifications === "string"
                    ? JSON.parse(p.specifications)
                    : p.specifications ?? {};
                const rows = Object.entries(s).map(([key, value]) => ({ key, value }));
                if (rows.length) setSpecs(rows);

                const paths = [p.primaryImage ?? p.primary_image ?? p.image, ...(p.images ?? [])]
                    .map((im) => (typeof im === "string" ? im : im?.image ?? im?.path ?? im?.url))
                    .filter(Boolean);
                setOldImages([...new Set(paths)].map((path) => `${imageUrl}/${path}`));
            })
            .catch(() => navigate("/admin-panel/products"));
    }, [id]);

    /* ---------- handlers ---------- */
    const handleChange = (e) => setForm({ ...form, [e.target.name]: e.target.value });

    const addImages = (e) => {
        const picked = Array.from(e.target.files);
        const valid = picked.filter((f) => TYPES.includes(f.type) && f.size <= MAX_SIZE);
        if (valid.length < picked.length) toast.error("Only JPG, PNG or WEBP up to 5MB.");
        if (images.length + valid.length > MAX_IMAGES) toast.error(`Maximum ${MAX_IMAGES} images.`);

        const added = valid.map((file) => ({ file, url: URL.createObjectURL(file) }));
        setImages([...images, ...added].slice(0, MAX_IMAGES));
        e.target.value = ""; // allows picking the same file again
    };

    const removeImage = (url) => {
        URL.revokeObjectURL(url);
        setImages(images.filter((i) => i.url !== url));
    };

    const updateSpec = (index, field, value) =>
        setSpecs(specs.map((row, i) => (i === index ? { ...row, [field]: value } : row)));

    const addSpec = () => setSpecs([...specs, { key: "", value: "" }]);

    const removeSpec = (index) => setSpecs(specs.filter((_, i) => i !== index));

    /* ---------- submit ---------- */
    const submit = (e) => {
        e.preventDefault();
        setSaving(true);
        setErrors({});

        const formData = new FormData();
        Object.entries(form).forEach(([key, value]) => formData.append(key, value));

        specs
            .filter((row) => row.key.trim())
            .forEach((row) => formData.append(`specifications[${row.key.trim()}]`, row.value));

        images.forEach((img, i) => {
            formData.append(`images[${i}][file]`, img.file);
            formData.append(`images[${i}][primary]`, img.url === mainUrl ? "1" : "0");
        });

        if (isEdit) formData.append("_method", "PUT");

        AxiosClient.post(isEdit ? `/products/${id}` : "/products", formData)
            .then(() => navigate("/admin-panel/products"))
            .catch((error) => {
                if (error.response?.status === 422) setErrors(error.response.data.errors);
                else toast.error("Something went wrong.");
            })
            .finally(() => setSaving(false));
    };

    /* ---------- errors ---------- */
    const showError = (name) => errors[name] && <small className="ap-error">{errors[name][0]}</small>;
    const inputClass = (name) => `ap-input${errors[name] ? " has-error" : ""}`;
    const imageKey = Object.keys(errors).find((key) => key.startsWith("images"));

    /* ---------- UI ---------- */
    return (
        <div className="ap-page">
            <Link to="/admin-panel/products" className="ap-back">← Back to products</Link>

            <div className="ap-head">
                <h2>{isEdit ? "Edit product" : "Create new product"}</h2>
            </div>

            <form className="ap-form-card" onSubmit={submit}>
                {/* images */}
                <div className="ap-upload-col">
                    <span className="ap-label">Images ({images.length}/{MAX_IMAGES})</span>
                    <small>Click an image to make it primary.</small>

                    {isEdit && images.length === 0 && (
                        <>
                            <small>Current images (new uploads replace them all):</small>
                            <div className="pf-thumbs">
                                {oldImages.map((url) => (
                                    <div key={url} className="pf-thumb">
                                        <img src={url} alt="" />
                                    </div>
                                ))}
                            </div>
                        </>
                    )}

                    <div className="pf-thumbs">
                        {images.map((img) => (
                            <div
                                key={img.url}
                                className="pf-thumb"
                                style={{ outline: img.url === mainUrl ? "3px solid #2563eb" : "none" }}
                            >
                                <img src={img.url} alt="" onClick={() => setPrimary(img.url)} />
                                <button type="button" onClick={() => removeImage(img.url)} aria-label="Remove image">×</button>
                            </div>
                        ))}

                        {images.length < MAX_IMAGES && (
                            <label className="pf-add">
                                +
                                <input type="file" accept={TYPES.join(",")} multiple hidden onChange={addImages} />
                            </label>
                        )}
                    </div>
                    {showError(imageKey)}
                </div>

                {/* fields */}
                <div className="ap-fields-col">
                    <label className="ap-field">
                        <span className="ap-label">Title</span>
                        <input className={inputClass("title")} name="title" maxLength={150} value={form.title} onChange={handleChange} />
                        {showError("title")}
                    </label>

                    <div className="pf-row">
                        <label className="ap-field">
                            <span className="ap-label">Price</span>
                            <input className={inputClass("price")} name="price" type="number" min="0" step="0.01" value={form.price} onChange={handleChange} />
                            {showError("price")}
                        </label>

                        <label className="ap-field">
                            <span className="ap-label">Category</span>
                            <select className={inputClass("category_id")} name="category_id" value={form.category_id} onChange={handleChange}>
                                <option value="">Select a category</option>
                                {categories.map((cat) => (
                                    <option key={cat.id} value={cat.id}>{cat.name}</option>
                                ))}
                            </select>
                            {showError("category_id")}
                        </label>
                    </div>

                    <label className="ap-field">
                        <span className="ap-label">Description</span>
                        <textarea className={inputClass("description")} name="description" rows={5} maxLength={250} value={form.description} onChange={handleChange} />
                        {showError("description")}
                    </label>

                    <div className="ap-field">
                        <span className="ap-label">Specifications</span>
                        <div className="pf-specs">
                            {specs.map((row, i) => (
                                <div key={i} className="pf-spec-row">
                                    <input className="ap-input" placeholder="Name" value={row.key} onChange={(e) => updateSpec(i, "key", e.target.value)} />
                                    <input className="ap-input" placeholder="Value" value={row.value} onChange={(e) => updateSpec(i, "value", e.target.value)} />
                                    <button type="button" className="pf-spec-remove" onClick={() => removeSpec(i)} aria-label="Remove specification">×</button>
                                </div>
                            ))}
                        </div>
                        <button type="button" className="pf-link" onClick={addSpec}>+ Add specification</button>
                        {showError("specifications")}
                    </div>

                    <div className="ap-form-actions">
                        <Link to="/admin-panel/products" className="ap-btn ap-btn--ghost">Cancel</Link>
                        <button className="ap-btn" disabled={saving}>
                            {saving ? "Saving..." : isEdit ? "Save changes" : "Create product"}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    );
}