import google
# ambil model
genai.GenerativeMode("gemini-3-flash-preview")

# menggunakan key API SENDIRI
genai.configure(api_key="AIzaSyBjDdUhvkTPYj8ya8NPOrn5PY8VUq6H6_E")

# pertanyaan
ask = input("mau tanya apa? ")

# mengolah isi dari pertanyaan
response = model.generate_content(ask)

# output
print(response.text)