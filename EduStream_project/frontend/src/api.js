import axios from "axios";

const API = axios.create({
  baseURL: "http://localhost:8000/api", // Change to your backend URL
});

export const login = (email, password) => API.post("/login", { email, password });
export const register = (name, email, password) =>
  API.post("/register", { name, email, password });
export const getCourses = () => API.get("/courses");
export const createOrder = (userId, courseId) =>
  API.post("/order", { user_id: userId, course_id: courseId });
