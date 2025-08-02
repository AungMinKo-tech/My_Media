import axios from "axios";
import { mapGetters } from "vuex";

export default {
    name: 'loginPage',
    data() {
        return {
            UserData: {
                email: "",
                password: "",
            },
            tokenStatus: false,
            userStatus: false,
        }
    },
    computed: {
        ...mapGetters(["storageToken", "storageUserData"]),
    },

    methods: {
        login() {
            this.$router.push({
                name: 'login',
            })
        },
        home() {
            this.$router.push({
                name: 'home',
            })
        },

        accountLogin() {
            axios.post("http://localhost:8000/api/user/login", this.UserData).then((response) => {
                if (response.data.token == null) {
                    this.userStatus = true;
                } else {
                    this.userStatus = false;
                    this.storeUserInfo(response);
                    this.home();
                }
            }).catch((error) => {
                console.log(error);
            });
        },

        storeUserInfo(response) {
            this.$store.dispatch('setToken', response.data.token);
            this.$store.dispatch('setUserData', response.data.user);
        },

        // check() {
        //     console.log(this.storageToken);
        //     console.log(this.storageUserData);
        // }
    },
};