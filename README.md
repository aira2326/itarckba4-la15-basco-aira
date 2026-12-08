# LA15 
Basco, Aira

 Part F — Reflection Answers
1. Your project answered one question last week and a second one this week. Name both questions, say which one your policy answers, and point at the file that answers the other.**
Last week, the project answered the question "Are you signed in?" using authentication middleware to protect the movies routes. This week, the policy answers a different question: "Are you allowed to perform this action?" specifically whether the signed-in user is an administrator. The authentication check lives in routes/web.php using middleware groups, while the authorization rules live in app/Policies/MoviePolicy.php.

2. role is not in your User model's $fillable, and yet you set it and saved it in Tinker. Explain why both of those are true, and say what $fillable is actually guarding you against.**
$fillable only protects against mass assignment from request forms — like when someone tries to send an extra 'role' field in a register or edit form. It does NOT block direct property assignment in code, which is why Tinker could set it directly. That separation means forms stay safe while administrative tools can still change the value when needed.

3. A signed-in non-admin typing your create address gets a 403. A guest typing the same address gets your login page. Say which layer produced each response, and why the two are deliberately different.**
The 403 response comes from the Gate/Policy layer — the user is authenticated but not authorized. The redirect-to-login comes from the auth middleware — the visitor isn't signed in at all. They're different because one says "you're in but can't go there" while the other says "you need to be in first."

4. Your list and detail pages are still open to everybody, and your policy says so. Explain why that is a decision and not something you forgot.**
Making the movie list and public details visible to everyone — guests included — is intentional. The application distinguishes between reading content (public) and modifying it (admin-only). That's why viewAny() and view() return true — information doesn't need to be locked behind a login wall.

5. The same rule is read by your controller and by your list page. What would go wrong if you had written that role check in both places by hand instead of in a policy?**
Duplicating the logic would create maintenance problems. If the rule ever changed — say from 'admin' to 'editor' — it would need updating in every single place it was written. A single source of truth in the policy ensures consistency and makes the system easier to maintain.

6. What does SESSION_LIFETIME count, what does it not count, and why was there no warning before you found yourself logged out?**
It counts idle time — the time since your last request — not total session duration or clock time. There's no warning because checking would require pinging the server in the background, which adds complexity and privacy concerns. The stateless nature of HTTP means the server simply expires the session silently on the next request.
